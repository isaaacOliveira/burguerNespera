<?php

namespace App\Http\Controllers;

use App\Models\Burger;
use App\Models\DeliveryAddress;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function isAdminUser(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    // 1. Ver o Dashboard do cliente (bloqueia Admin e redireciona para o painel Admin)
    public function index(Request $request)
    {
        if ($this->isAdminUser()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Administradores não têm acesso ao painel do cliente.');
        }

        $orders = Order::where('user_id', auth()->id())
            ->with('burger')
            ->orderBy('created_at', 'desc')
            ->get();

        $selectedBurger = null;
        if ($request->filled('add_burger')) {
            $selectedBurger = Burger::find($request->query('add_burger'));
        }

        $addresses = DeliveryAddress::orderBy('id', 'asc')->get();

        return view('customer.dashboard', compact('orders', 'selectedBurger', 'addresses'));
    }

    // 2. Criar um novo pedido (aceitando quantidade definida pelo cliente)
    public function store(Request $request, Burger $burger)
    {
        if ($this->isAdminUser()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Administradores não podem criar pedidos no painel do cliente.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = $validated['quantity'] ?? 1;
        $totalPrice = $burger->price * $quantity;

        Order::create([
            'user_id'     => auth()->id(),
            'burger_id'   => $burger->id,
            'quantity'    => $quantity,
            'total_price' => $totalPrice,
            'status'      => 'pendente',
        ]);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', "Pedido de {$quantity}x {$burger->name} adicionado aos teus pedidos!");
    }

    // 3. Atualizar a quantidade de um pedido pendente
    public function updateQuantity(Request $request, Order $order)
    {
        if ($this->isAdminUser()) {
            return redirect()->route('admin.dashboard');
        }

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pendente') {
            return redirect()->back()->with('error', 'Só podes alterar a quantidade de pedidos pendentes.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = $validated['quantity'];
        $unitPrice = $order->burger->price ?? ($order->quantity > 0 ? $order->total_price / $order->quantity : 0);

        $order->update([
            'quantity'    => $quantity,
            'total_price' => $unitPrice * $quantity,
        ]);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', "Quantidade do pedido #{$order->id} atualizada para {$quantity}x.");
    }

    // 4. Cancelar o pedido (Apenas se estiver pendente)
    public function cancel(Order $order)
    {
        if ($this->isAdminUser()) {
            return redirect()->route('admin.dashboard');
        }

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status === 'pendente') {
            $order->update(['status' => 'cancelado']);
            return redirect()->back()->with('success', 'Pedido cancelado.');
        }

        return redirect()->back()->with('error', 'Este pedido já está em preparação e não pode ser cancelado.');
    }

    // 5. Finalizar pedido após pagamento Express com ID do cliente e itens selecionados
    public function checkout(Request $request)
    {
        if ($this->isAdminUser()) {
            return response()->json([
                'message' => 'Administradores não podem finalizar pedidos de cliente.',
            ], 403);
        }

        $validated = $request->validate([
            'payment_method'   => ['required', 'in:express'],
            'proof_image'      => ['required', 'image', 'max:5120'], // até 5MB
            'delivery_address' => ['nullable', 'string', 'max:255'],
            'delivery_fee'     => ['nullable', 'numeric', 'min:0'],
            'items'            => ['required', 'string'], // JSON vindo do JS
        ]);

        $items = json_decode($validated['items'], true);

        if (!is_array($items) || count($items) === 0) {
            return response()->json([
                'message' => 'Seleciona pelo menos um item na lista antes de pagar.',
            ], 422);
        }

        $proofPath = $request->file('proof_image')->store('comprovantes', 'public');
        $clientId = auth()->id();
        $deliveryFee = (float) ($validated['delivery_fee'] ?? 0);
        $deliveryAddress = $validated['delivery_address'] ?? null;

        $createdOrders = [];

        DB::beginTransaction();
        try {
            foreach ($items as $index => $item) {
                $burgerId = $item['burger_id'] ?? null;
                $quantity = max(1, min(99, (int) ($item['quantity'] ?? 1)));

                $burger = Burger::find($burgerId);
                if (!$burger) {
                    continue;
                }

                $subtotal = (float) $burger->price * $quantity;
                // Aplica o frete apenas no primeiro item do pedido para não duplicar o valor total
                $feeForThisOrder = ($index === 0) ? $deliveryFee : 0;

                $orderData = [
                    'user_id'     => $clientId,
                    'burger_id'   => $burger->id,
                    'quantity'    => $quantity,
                    'total_price' => $subtotal + $feeForThisOrder,
                    'status'      => 'pendente',
                ];

                // Se já tiveres adicionado estas colunas na tabela orders, descomenta:
                // $orderData['payment_method'] = 'express';
                // $orderData['proof_image'] = $proofPath;
                // $orderData['delivery_address'] = $deliveryAddress;
                // $orderData['delivery_fee'] = $feeForThisOrder;

                $createdOrders[] = Order::create($orderData);
            }

            if (count($createdOrders) === 0) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Nenhum produto válido foi encontrado para finalizar.',
                ], 422);
            }

            DB::commit();

            return response()->json([
                'message'      => 'Pagamento Express confirmado e pedido enviado ao Administrador com sucesso!',
                'client_id'    => $clientId,
                'completed_at' => now()->format('d/m/Y H:i'),
                'orders_count' => count($createdOrders),
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao registar o pedido: ' . $e->getMessage(),
            ], 500);
        }
    }
}
