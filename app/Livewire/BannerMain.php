<?php

namespace App\Livewire;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BannerMain extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $bannerId = null;

    public string $titulo = '';

    public string $subtitulo = '';

    public string $texto_boton = '';

    public ?TemporaryUploadedFile $imagen = null;

    public ?string $imagenActual = null;

    public string $destino_tipo = 'catalogo';

    public string $destino_valor = '';

    public int $orden = 1;

    public int $duracion_segundos = 5;

    public bool $activo = true;

    public string $fecha_inicio = '';

    public string $fecha_fin = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDestinoTipo(): void
    {
        $this->destino_valor = '';
        $this->resetValidation('destino_valor');
    }

    /**
     * @return array<string, string>
     */
    protected function rules(): array
    {
        $requiereValor = in_array($this->destino_tipo, ['categoria', 'marca', 'producto', 'personalizado'], true);

        return [
            'titulo' => 'required|string|max:160',
            'subtitulo' => 'nullable|string|max:255',
            'texto_boton' => 'nullable|string|max:80',
            'imagen' => ($this->bannerId ? 'nullable' : 'required').'|image|max:4096',
            'destino_tipo' => 'required|in:catalogo,categoria,marca,producto,ofertas,personalizado',
            'destino_valor' => $requiereValor ? 'required|string|max:255' : 'nullable|string|max:255',
            'orden' => 'required|integer|min:1|max:999',
            'duracion_segundos' => 'required|integer|min:2|max:60',
            'activo' => 'boolean',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date'.($this->fecha_inicio !== '' ? '|after_or_equal:fecha_inicio' : ''),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'imagen.required' => 'Selecciona una imagen para el banner.',
            'destino_valor.required' => 'Selecciona o escribe el destino del enlace.',
            'duracion_segundos.min' => 'La duración mínima es 2 segundos.',
            'duracion_segundos.max' => 'La duración máxima es 60 segundos.',
            'fecha_fin.after_or_equal' => 'La fecha de finalización debe ser igual o posterior a la fecha de inicio.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'subtitulo' => 'subtítulo',
            'texto_boton' => 'texto del botón',
            'imagen' => 'imagen del banner',
            'destino_tipo' => 'tipo de destino',
            'destino_valor' => 'destino',
            'duracion_segundos' => 'duración',
            'fecha_inicio' => 'fecha de inicio',
            'fecha_fin' => 'fecha de fin',
        ];
    }

    private function eliminarImagenSegura(?string $ruta, int $excludeId): void
    {
        if (! $ruta) {
            return;
        }

        $usadaPorOtro = Banner::where('imagen', $ruta)
            ->where('id', '!=', $excludeId)
            ->exists();

        if (! $usadaPorOtro && Storage::disk('public')->exists($ruta)) {
            Storage::disk('public')->delete($ruta);
        }
    }

    public function create(): void
    {
        $this->resetForm();
        $this->orden = ((int) Banner::max('orden')) + 1;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $banner = Banner::findOrFail($id);

        $this->resetForm();
        $this->bannerId = $banner->id;
        $this->titulo = $banner->titulo;
        $this->subtitulo = $banner->subtitulo ?? '';
        $this->texto_boton = $banner->texto_boton ?? '';
        $this->imagenActual = $banner->imagen;
        $this->destino_tipo = $banner->destino_tipo;
        $this->destino_valor = $banner->destino_valor ?? '';
        $this->orden = (int) $banner->orden;
        $this->duracion_segundos = (int) $banner->duracion_segundos;
        $this->activo = (bool) $banner->activo;
        $this->fecha_inicio = $banner->fecha_inicio ? $banner->fecha_inicio->format('Y-m-d\TH:i') : '';
        $this->fecha_fin = $banner->fecha_fin ? $banner->fecha_fin->format('Y-m-d\TH:i') : '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $usaValor = in_array($this->destino_tipo, ['categoria', 'marca', 'producto', 'personalizado'], true);

        $data = [
            'titulo' => trim($this->titulo),
            'subtitulo' => trim($this->subtitulo) !== '' ? trim($this->subtitulo) : null,
            'texto_boton' => trim($this->texto_boton) !== '' ? trim($this->texto_boton) : null,
            'destino_tipo' => $this->destino_tipo,
            'destino_valor' => $usaValor ? trim($this->destino_valor) : null,
            'orden' => (int) $this->orden,
            'duracion_segundos' => (int) $this->duracion_segundos,
            'activo' => $this->activo,
            'fecha_inicio' => $this->fecha_inicio !== '' ? $this->fecha_inicio : null,
            'fecha_fin' => $this->fecha_fin !== '' ? $this->fecha_fin : null,
        ];

        if ($this->imagen) {
            $data['imagen'] = $this->imagen->store('banners', 'public');
        }

        if ($this->bannerId) {
            $banner = Banner::findOrFail($this->bannerId);

            if ($this->imagen && $banner->imagen) {
                $this->eliminarImagenSegura($banner->imagen, $banner->id);
            }

            $banner->update($data);
            session()->flash('mensaje', 'Banner actualizado.');
        } else {
            Banner::create($data);
            session()->flash('mensaje', 'Banner creado.');
        }

        $this->closeForm();
    }

    public function toggleActivo(int $id): void
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['activo' => ! $banner->activo]);
    }

    public function cambiarOrden(int $id, int $delta): void
    {
        $banner = Banner::findOrFail($id);
        $nuevoOrden = max(1, ((int) $banner->orden) + $delta);
        $banner->update(['orden' => $nuevoOrden]);
    }

    public function delete(int $id): void
    {
        $banner = Banner::findOrFail($id);
        $this->eliminarImagenSegura($banner->imagen, $banner->id);
        $banner->delete();

        session()->flash('mensaje', 'Banner eliminado.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm(): void
    {
        $this->reset([
            'bannerId', 'titulo', 'subtitulo', 'texto_boton',
            'imagen', 'imagenActual', 'destino_valor',
            'fecha_inicio', 'fecha_fin',
        ]);
        $this->destino_tipo = 'catalogo';
        $this->orden = 1;
        $this->duracion_segundos = 5;
        $this->activo = true;
        $this->resetValidation();
    }

    public function render(): View
    {
        $banners = Banner::when($this->search !== '', function ($query) {
            $query->where(function ($q) {
                $q->where('titulo', 'like', '%'.$this->search.'%')
                    ->orWhere('subtitulo', 'like', '%'.$this->search.'%');
            });
        })
            ->orderBy('orden')
            ->orderBy('id')
            ->paginate(10);

        $vistaPreviaUrl = '';
        if ($this->imagen && $this->imagen->isPreviewable()) {
            $vistaPreviaUrl = $this->imagen->temporaryUrl();
        } elseif ($this->imagenActual) {
            $vistaPreviaUrl = asset('storage/'.$this->imagenActual);
        }

        return view('livewire.banner-main', [
            'banners' => $banners,
            'brands' => Brand::where('activo', true)->orderBy('nombre')->get(),
            'categories' => Category::where('activo', true)->orderBy('nombre')->get(),
            'products' => Product::where('activo', true)->orderBy('nombre')->get(['id', 'nombre', 'sku']),
            'vistaPreviaUrl' => $vistaPreviaUrl,
        ]);
    }
}
