<?php

namespace App\Livewire;

use App\Models\Brand;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BrandMain extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $brandId = null;

    public string $nombre = '';

    public bool $activo = true;

    public ?TemporaryUploadedFile $logo = null;

    public ?string $logoActual = null;

    public bool $eliminarLogo = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedLogo(): void
    {
        if ($this->logo) {
            $this->eliminarLogo = false;
        }
    }

    /**
     * @return array<string, string>
     */
    protected function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100|unique:brands,nombre,'.$this->brandId,
            'activo' => 'boolean',
            'logo' => 'nullable|image|max:2048',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'logo' => 'logo de la marca',
        ];
    }

    private function eliminarLogoSeguro(?string $ruta, int $excludeBrandId): void
    {
        if (! $ruta) {
            return;
        }

        $usadoPorOtra = Brand::where('logo', $ruta)
            ->where('id', '!=', $excludeBrandId)
            ->exists();

        if (! $usadoPorOtra && Storage::disk('public')->exists($ruta)) {
            Storage::disk('public')->delete($ruta);
        }
    }

    public function quitarLogo(): void
    {
        $this->logo = null;
        $this->eliminarLogo = true;
        $this->resetValidation('logo');
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $brand = Brand::findOrFail($id);

        $this->resetForm();
        $this->brandId = $brand->id;
        $this->nombre = $brand->nombre;
        $this->activo = (bool) $brand->activo;
        $this->logoActual = $brand->logo;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nombre' => $this->nombre,
            'activo' => $this->activo,
        ];

        if ($this->logo && ! $this->eliminarLogo) {
            $data['logo'] = $this->logo->store('marcas', 'public');
        } elseif ($this->eliminarLogo) {
            $data['logo'] = null;
        }

        if ($this->brandId) {
            $brand = Brand::findOrFail($this->brandId);

            if ((($this->logo && ! $this->eliminarLogo) || $this->eliminarLogo) && $brand->logo) {
                $this->eliminarLogoSeguro($brand->logo, $brand->id);
            }

            $brand->update($data);
            session()->flash('mensaje', 'Marca actualizada.');
        } else {
            Brand::create($data);
            session()->flash('mensaje', 'Marca creada.');
        }

        $this->closeForm();
    }

    public function toggleActivo(int $id): void
    {
        $brand = Brand::findOrFail($id);
        $brand->update(['activo' => ! $brand->activo]);
    }

    public function delete(int $id): void
    {
        $brand = Brand::withCount('products')->findOrFail($id);

        if ($brand->products_count > 0) {
            session()->flash('error', 'No se puede eliminar: tiene zapatillas asociadas.');

            return;
        }

        $this->eliminarLogoSeguro($brand->logo, $brand->id);
        $brand->delete();
        session()->flash('mensaje', 'Marca eliminada.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm(): void
    {
        $this->reset(['brandId', 'nombre', 'logo', 'logoActual']);
        $this->eliminarLogo = false;
        $this->activo = true;
        $this->resetValidation();
    }

    public function render(): View
    {
        $brands = Brand::withCount('products')
            ->where('nombre', 'like', '%'.$this->search.'%')
            ->orderBy('nombre')
            ->paginate(8);

        $vistaPreviaLogoUrl = '';
        if (! $this->eliminarLogo) {
            if ($this->logo && $this->logo->isPreviewable()) {
                $vistaPreviaLogoUrl = $this->logo->temporaryUrl();
            } elseif ($this->logoActual) {
                $vistaPreviaLogoUrl = asset('storage/'.$this->logoActual);
            }
        }

        return view('livewire.brand-main', [
            'brands' => $brands,
            'vistaPreviaLogoUrl' => $vistaPreviaLogoUrl,
        ]);
    }
}
