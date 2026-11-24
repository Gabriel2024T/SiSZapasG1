<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ProductMain extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public string $filtroMarca = '';

    public string $filtroCategoria = '';

    public bool $showForm = false;

    public ?int $productId = null;

    public int|string $brand_id = '';

    public int|string $category_id = '';

    public string $nombre = '';

    public string $sku = '';

    public string $descripcion = '';

    public float|int|string $precio = '';

    public bool $en_oferta = false;

    public float|int|string $descuento_porcentaje = '';

    public ?TemporaryUploadedFile $imagen = null;

    public ?string $imagenActual = null;

    public string $eliminarImagen = '0';

    public bool $destacado = false;

    public bool $activo = true;

    /**
     * @var array<int|string, int|string|null>
     */
    public array $stocks = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroMarca(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroCategoria(): void
    {
        $this->resetPage();
    }

    public function updatedImagen(): void
    {
        if ($this->imagen) {
            $this->eliminarImagen = '0';
        }
    }

    public function updatedEnOferta(bool $value): void
    {
        if (! $value) {
            $this->descuento_porcentaje = '';
            $this->resetValidation('descuento_porcentaje');
        }
    }

    public function quitarDescuento(): void
    {
        $this->en_oferta = false;
        $this->descuento_porcentaje = '';
        $this->resetValidation('descuento_porcentaje');
    }

    /**
     * @return array<string, string>
     */
    protected function rules(): array
    {
        return [
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'nombre' => 'required|string|max:150',
            'sku' => 'required|string|max:50|unique:products,sku,'.$this->productId,
            'descripcion' => 'nullable|string|max:1000',
            'precio' => 'required|numeric|min:0.01|max:99999',
            'en_oferta' => 'boolean',
            'descuento_porcentaje' => $this->en_oferta
                ? 'required|numeric|min:1|max:99'
                : 'nullable|numeric|min:0|max:99',
            'imagen' => 'nullable|image|max:2048',
            'destacado' => 'boolean',
            'activo' => 'boolean',
            'stocks.*' => 'nullable|integer|min:0|max:9999',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'descuento_porcentaje.required' => 'Ingresa un porcentaje de descuento entre 1% y 99%.',
            'descuento_porcentaje.numeric' => 'El porcentaje de descuento debe ser un número.',
            'descuento_porcentaje.min' => 'El descuento debe ser al menos 1% (no se permiten valores negativos ni 0%).',
            'descuento_porcentaje.max' => 'El descuento no puede ser igual ni superior al 100% (máximo 99%).',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'brand_id' => 'marca',
            'category_id' => 'categoría',
            'precio' => 'precio original',
            'descuento_porcentaje' => 'porcentaje de descuento',
            'imagen' => 'foto',
        ];
    }

    /**
     * @return array<int, int>
     */
    private function tallas(): array
    {
        return range(36, 45);
    }

    private function eliminarArchivoSeguro(?string $ruta, int $excludeProductId): void
    {
        if (! $ruta) {
            return;
        }

        $usadaPorOtro = Product::where('imagen', $ruta)
            ->where('id', '!=', $excludeProductId)
            ->exists();

        if (! $usadaPorOtro && Storage::disk('public')->exists($ruta)) {
            Storage::disk('public')->delete($ruta);
        }
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $product = Product::with('sizes')->findOrFail($id);

        $this->resetForm();
        $this->productId = $product->id;
        $this->brand_id = (string) $product->brand_id;
        $this->category_id = (string) $product->category_id;
        $this->nombre = $product->nombre;
        $this->sku = $product->sku;
        $this->descripcion = $product->descripcion ?? '';
        if ($product->tieneDescuento()) {
            $this->precio = number_format((float) $product->precio_anterior, 2, '.', '');
            $this->en_oferta = true;
            $this->descuento_porcentaje = (string) $product->porcentajeDescuento();
        } else {
            $this->precio = number_format((float) $product->precio, 2, '.', '');
            $this->en_oferta = false;
            $this->descuento_porcentaje = '';
        }
        $this->imagenActual = $product->imagen;
        $this->destacado = (bool) $product->destacado;
        $this->activo = (bool) $product->activo;

        $existentes = $product->sizes->pluck('stock', 'talla');
        foreach ($this->tallas() as $talla) {
            $this->stocks[$talla] = (int) ($existentes[(string) $talla] ?? 0);
        }

        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $quiereEliminar = $this->eliminarImagen === '1';

        $precioOriginal = round((float) $this->precio, 2);
        $precioFinal = $precioOriginal;
        $precioAnterior = null;

        if ($this->en_oferta && is_numeric($this->descuento_porcentaje) && (float) $this->descuento_porcentaje > 0) {
            $porcentaje = (float) $this->descuento_porcentaje;
            $precioAnterior = $precioOriginal;
            $precioFinal = round($precioOriginal * (1 - ($porcentaje / 100)), 2);
        }

        $data = [
            'brand_id' => (int) $this->brand_id,
            'category_id' => (int) $this->category_id,
            'nombre' => $this->nombre,
            'sku' => strtoupper(trim($this->sku)),
            'descripcion' => $this->descripcion ?: null,
            'precio' => $precioFinal,
            'precio_anterior' => $precioAnterior,
            'destacado' => $this->destacado,
            'activo' => $this->activo,
        ];

        if ($this->imagen && ! $quiereEliminar) {
            $data['imagen'] = $this->imagen->store('zapatillas', 'public');
        } elseif ($quiereEliminar) {
            $data['imagen'] = null;
        }

        if ($this->productId) {
            $product = Product::findOrFail($this->productId);

            if ((($this->imagen && ! $quiereEliminar) || $quiereEliminar) && $product->imagen) {
                $this->eliminarArchivoSeguro($product->imagen, $product->id);
            }

            $product->update($data);
            $mensaje = 'Zapatilla actualizada.';
        } else {
            $product = Product::create($data);
            $mensaje = 'Zapatilla creada.';
        }

        foreach ($this->tallas() as $talla) {
            $product->sizes()->updateOrCreate(
                ['talla' => (string) $talla],
                ['stock' => (int) ($this->stocks[$talla] ?? 0)]
            );
        }

        session()->flash('mensaje', $mensaje);
        $this->closeForm();
    }

    public function toggleActivo(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['activo' => ! $product->activo]);
    }

    public function toggleDestacado(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['destacado' => ! $product->destacado]);
    }

    public function delete(int $id): void
    {
        $product = Product::findOrFail($id);

        $this->eliminarArchivoSeguro($product->imagen, $product->id);

        $product->delete();
        session()->flash('mensaje', 'Zapatilla eliminada.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm(): void
    {
        $this->reset([
            'productId', 'brand_id', 'category_id', 'nombre', 'sku',
            'descripcion', 'precio', 'descuento_porcentaje', 'imagen', 'imagenActual',
        ]);
        $this->en_oferta = false;
        $this->eliminarImagen = '0';
        $this->destacado = false;
        $this->activo = true;
        $this->stocks = array_fill_keys($this->tallas(), 0);
        $this->resetValidation();
    }

    public function render(): View
    {
        $products = Product::with(['brand', 'category'])
            ->withSum('sizes as stock_total', 'stock')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('nombre', 'like', '%'.$this->search.'%')
                        ->orWhere('sku', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filtroMarca !== '', fn ($query) => $query->where('brand_id', $this->filtroMarca))
            ->when($this->filtroCategoria !== '', fn ($query) => $query->where('category_id', $this->filtroCategoria))
            ->orderBy('nombre')
            ->paginate(8);

        $vistaPreviaUrl = '';
        if ($this->eliminarImagen !== '1') {
            if ($this->imagen && $this->imagen->isPreviewable()) {
                $vistaPreviaUrl = $this->imagen->temporaryUrl();
            } elseif ($this->imagenActual) {
                $vistaPreviaUrl = asset('storage/'.$this->imagenActual);
            }
        }

        $precioFinalPreview = null;
        $ahorroPreview = null;
        if ($this->en_oferta && is_numeric($this->precio) && (float) $this->precio > 0 && is_numeric($this->descuento_porcentaje)) {
            $porcentaje = (float) $this->descuento_porcentaje;
            if ($porcentaje >= 1 && $porcentaje <= 99) {
                $precioOriginal = round((float) $this->precio, 2);
                $precioFinalPreview = round($precioOriginal * (1 - ($porcentaje / 100)), 2);
                $ahorroPreview = round($precioOriginal - $precioFinalPreview, 2);
            }
        }

        return view('livewire.product-main', [
            'products' => $products,
            'brands' => Brand::orderBy('nombre')->get(),
            'categories' => Category::orderBy('nombre')->get(),
            'tallas' => $this->tallas(),
            'vistaPreviaUrl' => $vistaPreviaUrl,
            'precioFinalPreview' => $precioFinalPreview,
            'ahorroPreview' => $ahorroPreview,
        ]);
    }
}
