<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\UnidadMedida;
use App\Models\ProductoImagen;
use App\Models\Sucursal;
use App\Models\Kardex;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Milon\Barcode\Facades\DNS1DFacade as DNS1D;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with([
            'categoria',
            'marca',
            'unidad'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'inventario.productos.index',
            compact('productos')
        );
    }

    public function create()
    {
        $categorias = Categoria::where(
            'estado',
            1
        )->get();

        $marcas = Marca::where(
            'estado',
            1
        )->get();

        $unidades = UnidadMedida::where(
            'estado',
            1
        )->get();

        $sucursales = Sucursal::where(
            'estado',
            1
        )->get();

        return view(
            'inventario.productos.create',
            compact(
                'categorias',
                'marcas',
                'unidades',
                'sucursales'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'categoria_id' => 'required',
            'marca_id' => 'required',
            'unidad_medida_id' => 'required',

            'nombre' => 'required',

            'precio_compra' => 'required',
            'precio_venta' => 'required',

        ]);

        DB::beginTransaction();

        try {

            // IMAGEN PRINCIPAL

            $imagen = null;

            if ($request->hasFile('imagen')) {

                $imagen = $request->file('imagen')
                    ->store('productos', 'public');
            }

            // SKU

            $sku = 'PROD-' . time();

            // BARCODE

            $barcode = rand(1000000000, 9999999999);

            $barcodeImage = DNS1D::getBarcodePNG(
                $barcode,
                'C128'
            );

            $barcodePath = 'barcode/' . $barcode . '.png';

            Storage::disk('public')->put(

                $barcodePath,

                base64_decode($barcodeImage)

            );

          // QR CODE

                $qr = (string) time();

                $qrPath = 'qrcode/' . $qr . '.svg';

               $qrImage = QrCode::format('svg')
                ->size(300)
                ->generate($qr);

                Storage::disk('public')->put(

                    $qrPath,

                    $qrImage

                );

             

            // PRODUCTO

            $producto = Producto::create([

                'categoria_id' => $request->categoria_id,

                'marca_id' => $request->marca_id,

                'unidad_medida_id' =>
                    $request->unidad_medida_id,

                'nombre' => $request->nombre,

                'slug' => Str::slug(
                    $request->nombre
                ),

                'sku' => $sku,

                'codigo_barras' => $barcodePath,

                'codigo_qr' => $qrPath,

                'descripcion' =>
                    $request->descripcion,

                'precio_compra' =>
                    $request->precio_compra,

                'precio_venta' =>
                    $request->precio_venta,

                'stock_minimo' =>
                    $request->stock_minimo ?? 0,

                'stock_actual' =>
                    $request->stock_actual ?? 0,

                'tiene_igv' =>
                    $request->tiene_igv ?? 1,

                'imagen' => $imagen,

                'estado' =>
                    $request->estado ?? 1,

            ]);

            // MULTIPLES IMAGENES

            if ($request->hasFile('imagenes')) {

                foreach (
                    $request->file('imagenes')
                    as $img
                ) {

                    $ruta = $img->store(
                        'productos',
                        'public'
                    );

                    ProductoImagen::create([

                        'producto_id' =>
                            $producto->id,

                        'imagen' => $ruta

                    ]);
                }
            }

            // STOCK POR SUCURSAL

            if (!empty($request->sucursales)) {

                foreach (
                    $request->sucursales
                    as $sucursal
                ) {

                    $producto->sucursales()
                        ->attach(

                            $sucursal,

                            [
                                'stock' =>
                                    $request->stock_actual ?? 0
                            ]
                        );
                }
            }

            // KARDEX INICIAL

           if (
                $request->stock_actual > 0 &&
                $request->sucursales
            ) {

                foreach (
                    $request->sucursales
                    as $sucursal
                ) {

                    Kardex::create([

                        'producto_id' =>
                            $producto->id,

                        'sucursal_id' =>
                            $sucursal,

                        'tipo' => 'AJUSTE',

                        'cantidad' =>
                            $request->stock_actual,

                        'precio' =>
                            $request->precio_compra,

                        'stock_anterior' => 0,

                        'stock_nuevo' =>
                            $request->stock_actual,

                        'detalle' =>
                            'Stock inicial producto'

                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('productos.index')
                ->with(
                    'success',
                    'Producto registrado'
                );

        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();

            return back()->with(

                'error',
                $e->getMessage()

            );
        }
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();

        $marcas = Marca::all();

        $unidades = UnidadMedida::all();

        $sucursales = Sucursal::all();

        return view(
            'inventario.productos.edit',
            compact(
                'producto',
                'categorias',
                'marcas',
                'unidades',
                'sucursales'
            )
        );
    }

    public function update(
        Request $request,
        Producto $producto
    ) {

        $request->validate([

            'nombre' => 'required',

        ]);

        // IMAGEN PRINCIPAL

        if ($request->hasFile('imagen')) {

            $imagen = $request->file('imagen')
                ->store('productos', 'public');

            $producto->imagen = $imagen;
        }

        $producto->categoria_id =
            $request->categoria_id;

        $producto->marca_id =
            $request->marca_id;

        $producto->unidad_medida_id =
            $request->unidad_medida_id;

        $producto->nombre =
            $request->nombre;

        $producto->slug =
            Str::slug($request->nombre);

        $producto->descripcion =
            $request->descripcion;

        $producto->precio_compra =
            $request->precio_compra;

        $producto->precio_venta =
            $request->precio_venta;

        $producto->stock_minimo =
            $request->stock_minimo;

        $producto->stock_actual =
            $request->stock_actual;

        $producto->tiene_igv =
            $request->tiene_igv ?? 1;

        $producto->estado =
            $request->estado ?? 1;


            // REGENERAR BARCODE

            $barcode = rand(1000000000, 9999999999);

            $barcodeImage = DNS1D::getBarcodePNG(
                $barcode,
                'C128'
            );

            $barcodePath = 'barcode/' . $barcode . '.png';

            Storage::disk('public')->put(

                $barcodePath,

                base64_decode($barcodeImage)

            );

            $producto->codigo_barras =
                $barcodePath;

           // QR CODE

            $qr = (string) time();

            $qrPath = 'qrcode/' . $qr . '.svg';

            $qrImage = QrCode::format('svg')
            ->size(300)
            ->generate($qr);

            Storage::disk('public')->put(

                $qrPath,

                $qrImage

            );

            $producto->codigo_qr = $qrPath;


        $producto->save();

        // NUEVAS IMAGENES

        if ($request->hasFile('imagenes')) {

            foreach (
                $request->file('imagenes')
                as $img
            ) {

                $ruta = $img->store(
                    'productos',
                    'public'
                );

                ProductoImagen::create([

                    'producto_id' =>
                        $producto->id,

                    'imagen' => $ruta

                ]);
            }
        }

        return redirect()
            ->route('productos.index')
            ->with(
                'success',
                'Producto actualizado'
            );
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()
            ->route('productos.index')
            ->with(
                'success',
                'Producto eliminado'
            );
    }
}