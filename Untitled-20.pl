use App\Http\Controllers\QueryController;

Route::get('/pedidos/usuario2', [QueryController::class, 'pedidosUsuario2']);
Route::get('/pedidos/detallados', [QueryController::class, 'pedidosConUsuarios']);
Route::get('/pedidos/rango', [QueryController::class, 'pedidosPorRango']);
Route::get('/usuarios/r', [QueryController::class, 'usuariosConR']);
Route::get('/pedidos/usuario5/count', [QueryController::class, 'totalPedidosUsuario5']);
Route::get('/pedidos/ordenados', [QueryController::class, 'pedidosOrdenados']);
Route::get('/pedidos/suma', [QueryController::class, 'sumaTotalPedidos']);
Route::get('/pedidos/minimo', [QueryController::class, 'pedidoMasEconomico']);
Route::get('/pedidos/agrupados', [QueryController::class, 'pedidosAgrupadosPorUsuario']);
