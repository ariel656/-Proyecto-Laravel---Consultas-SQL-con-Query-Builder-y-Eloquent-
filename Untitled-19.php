<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Order;

class QueryController extends Controller
{
    // 2️⃣ Pedidos del usuario con ID 2
    public function pedidosUsuario2()
    {
        $pedidos = Order::where('user_id', 2)->get();
        return response()->json($pedidos);
    }

    // 3️⃣ Pedidos con nombre y correo del usuario
    public function pedidosConUsuarios()
    {
        $data = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name', 'users.email')
            ->get();
        return response()->json($data);
    }

    // 4️⃣ Pedidos entre $100 y $250
    public function pedidosPorRango()
    {
        $pedidos = DB::table('orders')->whereBetween('total', [100, 250])->get();
        return response()->json($pedidos);
    }

    // 5️⃣ Usuarios cuyos nombres comienzan con "R"
    public function usuariosConR()
    {
        $usuarios = User::where('name', 'like', 'R%')->get();
        return response()->json($usuarios);
    }

    // 6️⃣ Total de pedidos para el usuario con ID 5
    public function totalPedidosUsuario5()
    {
        $total = DB::table('orders')->where('user_id', 5)->count();
        return response()->json(['total_pedidos' => $total]);
    }

    // 7️⃣ Pedidos + usuario ordenados por total DESC
    public function pedidosOrdenados()
    {
        $data = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name', 'users.email')
            ->orderBy('orders.total', 'desc')
            ->get();
        return response()->json($data);
    }

    // 8️⃣ Suma total del campo "total"
    public function sumaTotalPedidos()
    {
        $suma = DB::table('orders')->sum('total');
        return response()->json(['suma_total' => $suma]);
    }

    // 9️⃣ Pedido más económico con nombre del usuario
    public function pedidoMasEconomico()
    {
        $pedido = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name')
            ->orderBy('orders.total', 'asc')
            ->first();
        return response()->json($pedido);
    }

    // 🔟 Agrupar pedidos por usuario
    public function pedidosAgrupadosPorUsuario()
    {
        $data = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'users.name as usuario',
                DB::raw('GROUP_CONCAT(orders.product) as productos'),
                DB::raw('SUM(orders.quantity) as cantidad_total'),
                DB::raw('SUM(orders.total) as total_usuario')
            )
            ->groupBy('users.name')
            ->get();

        return response()->json($data);
    }
}
