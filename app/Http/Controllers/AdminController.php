<?php

namespace App\Http\Controllers;

use App\Models\Burger;
use App\Models\DeliveryAddress;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // 1. Exibir o Dashboard com Hambúrgueres, Clientes, Pedidos e Endereços de Entrega
    public function dashboard()
    {
        // Mantém a listagem dos hambúrgueres mais recentes
        $burgers = Burger::latest()->get();

        // Carrega todos os utilizadores que não são administradores para a gestão de clientes
        $users = User::where('role', '!=', 'admin')->orderBy('name', 'asc')->get();

        // Carrega todos os pedidos com os dados do cliente e do hambúrguer associado
        $orders = Order::with(['user', 'burger'])->orderBy('created_at', 'desc')->get();

        // Carrega todos os endereços de entrega guardados na base de dados
        $deliveryAddresses = DeliveryAddress::orderBy('id', 'asc')->get();

        return view('admin.dashboard', compact('burgers', 'users', 'orders', 'deliveryAddresses'));
    }

    // 2. Guardar um Novo Hambúrguer (Usando link externo da imagem)
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'image'       => 'required|url', // Aceita o link direto da imagem
        ]);

        // Como o utilizador vai colar o link direto, guardamos o texto recebido
        Burger::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $request->image, // Guarda o link completo (ex: https://i.postimg.cc/...)
        ]);

        return redirect()->back()->with('with_success', 'Hambúrguer adicionado com sucesso!');
    }

    // 3. Remover um Hambúrguer
    public function destroy(Burger $burger)
    {
        // Como o link aponta para um site externo, basta remover o hambúrguer do banco de dados
        $burger->delete();

        return redirect()->back()->with('with_success', 'Hambúrguer removido!');
    }

    // 4. Editar/Salvar dados de um Cliente (Via Modal)
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        return redirect()->back()->with('success', 'Dados do cliente atualizados com sucesso!');
    }

    // 5. Eliminar/Banir um Cliente do Sistema
    public function destroyUser(User $user)
    {
        $user->delete();

        return redirect()->back()->with('success', 'Cliente removido do sistema.');
    }

    // 6. Atualizar o Estado do Pedido (Mudar de Pendente para Entregue)
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Estado do pedido atualizado!');
    }

    // 7. Salvar Novo Endereço de Entrega
    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'province'     => ['required', 'string', 'max:120'],
            'city'         => ['required', 'string', 'max:120'],
            'neighborhood' => ['required', 'string', 'max:120'],
            'street'       => ['required', 'string', 'max:200'],
            'price'        => ['required', 'numeric', 'min:0'],
        ]);

        DeliveryAddress::create($validated);

        return redirect()->back()->with('success', 'Endereço de entrega salvo com sucesso!');
    }

    // 8. Editar Endereço de Entrega Existente
    public function updateAddress(Request $request, DeliveryAddress $address)
    {
        $validated = $request->validate([
            'province'     => ['required', 'string', 'max:120'],
            'city'         => ['required', 'string', 'max:120'],
            'neighborhood' => ['required', 'string', 'max:120'],
            'street'       => ['required', 'string', 'max:200'],
            'price'        => ['required', 'numeric', 'min:0'],
        ]);

        $address->update($validated);

        return redirect()->back()->with('success', 'Endereço de entrega atualizado com sucesso!');
    }

    // 9. Excluir Endereço de Entrega
    public function destroyAddress(DeliveryAddress $address)
    {
        $address->delete();

        return redirect()->back()->with('success', 'Endereço de entrega excluído com sucesso!');
    }
}
