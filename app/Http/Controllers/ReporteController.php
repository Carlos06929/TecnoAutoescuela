<?php

namespace App\Http\Controllers;

use App\Mail\ComprasMail;
use App\Mail\ReporteVentasMail;
use App\Models\Compra;
use App\Models\marca;
use App\Models\NotaVenta;
use App\Models\PageVisit;
use App\Models\Producto;
use App\Models\categoria;

use App\Models\Proveedor;
use App\Exports\ProductosExport;
use App\Exports\ProveedoresExport;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Mail;

class ReporteController extends Controller
{
    public function producto($data)
    {
        if ($data == 'csv') {
            return Excel::download(new ProductosExport, 'productos.csv');
        } elseif ($data == 'xlsx') {
            return Excel::download(new ProductosExport, 'productos.xlsx');
        } else {
            $productos = Producto::all();
            $subcategorias = Subcategoria::get();
            $pdf = PDF::loadView('administrador.reportes.producto', compact('productos', 'subcategorias'));
            return $pdf->stream();
        }
    }

    public function proveedor($data)
    {
        if ($data == 'csv') {
            return Excel::download(new ProveedoresExport, 'proveedores.csv');
        } elseif ($data == 'xlsx') {
            return Excel::download(new ProveedoresExport, 'proveedores.xlsx');
        } else {
            $pdf = PDF::loadView('administrador.reportes.proveedor');
            return $pdf->stream();
        }
    }

    public function reporte_ventas() {
        //Visitas
        $page = 'ReporteVentaADM-Index'; // Reemplaza con el nombre único de tu página
        $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
        $pageVisitsCount = $pageVisits->visits;

        // Incrementa el contador
        $pageVisits->increment('visits');
        //
        $nota_ventas = NotaVenta::paginate(10);
        $clientes = User::where('tipo', 'Cliente')->get();
        return view('administrador.reportes.reporte_ventas', compact('clientes', 'nota_ventas', 'pageVisitsCount'));
    }
    public function reporte_compras() {
        //Visitas
        $page = 'ReporteCompraADM-Index'; // Reemplaza con el nombre único de tu página
        $pageVisits = PageVisit::firstOrCreate(['page' => $page]);
        $pageVisitsCount = $pageVisits->visits;

        // Incrementa el contador
        $pageVisits->increment('visits');
        //
        $compras = Compra::select('compra.*', 'proveedors.nombre as proveedor_nombre', 'users.name as usuario_nombre')
        ->join('proveedors', 'compra.idproveedor', '=', 'proveedors.id')
        ->join('users', 'compra.idempleado', '=', 'users.id')
        ->paginate(10);
                $proveedores = Proveedor::all();
        $usuarios = User::where('tipo', 'Empleado')->get();
        return view('administrador.reportes.reporte_compras', compact('proveedores', 'compras', 'pageVisitsCount', 'usuarios'));
    }

    

    public function filtrarVentas(Request $request)
    {
        $query = NotaVenta::query();
        
        if ($request->cliente) {
            $query->where('usuario_id', $request->cliente);
        }
        
        if ($request->fecha_inicial) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_inicial);
        }
        
        if ($request->fecha_fin) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_fin);
        }
        
        $nota_ventas = $query->with('users')->paginate(10);
        
        if ($request->ajax()) {
            return response()->json([
                'nota_ventas' => $nota_ventas,
                'links' => $nota_ventas->links()->toHtml()
            ]);
        }
    }

    public function filtrarCompras(Request $request)
    {
        $query = Compra::select('compra.*', 'proveedors.nombre as proveedor_nombre', 'users.name as usuario_nombre')
        ->join('proveedors', 'compra.idproveedor', '=', 'proveedors.id')
        ->join('users', 'compra.idempleado', '=', 'users.id');

        if ($request->proveedor) {
            $query->where('compra.idproveedor', $request->proveedor);
        }
        
        if ($request->usuario) {
            $query->where('compra.idempleado', $request->usuario);
        }
        
        if ($request->fecha_inicial) {
            $query->whereDate('compra.fechaHora', '>=', $request->fecha_inicial);
        }
        
        if ($request->fecha_fin) {
            $query->whereDate('compra.fechaHora', '<=', $request->fecha_fin);
        }
        
        $nota_ventas = $query->paginate(10);
        
        if ($request->ajax()) {
            return response()->json([
                'compras' => $nota_ventas,
                'links' => $nota_ventas->links()->toHtml()
            ]);
        }
    }


    public function reporte_ventas_send(Request $request)
    {
        $request->validate([
            'email_send' => 'required|email'
        ]);

        $query = NotaVenta::query();
        
        if ($request->cliente_id) {
            $query->where('usuario_id', $request->cliente_id);
        }
        if ($request->fecha_inicial) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_inicial);
        }
        if ($request->fecha_fin) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_fin);
        }

        $ventas = $query->with('users')->get();
        $cliente = User::find($request->cliente_id);

        $pdf = PDF::loadView('pdf.reporte_ventas', [
            'ventas' => $ventas,
            'cliente' => $cliente,
            'fecha_inicial' => $request->fecha_inicial,
            'fecha_fin' => $request->fecha_fin
        ]);

        Mail::to($request->email_send)
            ->send(new ReporteVentasMail(  
                $pdf->output(),
                        $request->fecha_inicial,
                        $request->fecha_fin,
                        $cliente));

        return response()->json(['message' => 'Reporte enviado correctamente']);
    }
    public function reporte_compras_send(Request $request)
    {
        $request->validate([
            'email_send' => 'required|email'
        ]);

        $query = Compra::select('compra.*', 'proveedors.nombre as proveedor_nombre', 'users.name as usuario_nombre')
        ->join('proveedors', 'compra.idproveedor', '=', 'proveedors.id')
        ->join('users', 'compra.idempleado', '=', 'users.id');

        if ($request->proveedor) {
            $query->where('compra.idproveedor', $request->proveedor);
        }
        
        if ($request->usuario) {
            $query->where('compra.idempleado', $request->usuario);
        }
        
        if ($request->fecha_inicial) {
            $query->whereDate('compra.fechaHora', '>=', $request->fecha_inicial);
        }
        
        if ($request->fecha_fin) {
            $query->whereDate('compra.fechaHora', '<=', $request->fecha_fin);
        }

        $compras = $query->get();
        $empleado = User::find($request->usaurio);
        $proveedor = Proveedor::find($request->proveedor);

        $pdf = PDF::loadView('pdf.reporte_compras', [
            'compras' => $compras,
            'empleado' => $empleado,
            'proveedor' => $proveedor,
            'fecha_inicial' => $request->fecha_inicial,
            'fecha_fin' => $request->fecha_fin
        ]);

        Mail::to($request->email_send)
            ->send(new ComprasMail(  
                $pdf->output(),
                        $request->fecha_inicial,
                        $request->fecha_fin,
                        $request->empleado,
                        $request->proveedor));

        return response()->json(['message' => 'Reporte enviado correctamente']);
    }


}
