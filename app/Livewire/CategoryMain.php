<?php

namespace App\Livewire;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CategoryMain extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $categoryId = null;

    public string $nombre = '';

    public string $descripcion = '';

    public bool $activo = true;

    public int $orden = 1;

    public ?TemporaryUploadedFile $imagen = null;

    public ?string $imagenActual = null;

    public bool $eliminarImagen = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedImagen(): void
    {
        if ($this->imagen) {
            $this->eliminarImagen = false;
        }
    }

    /**
     * @return array<string, string>
     */
    protected function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100|unique:categories,nombre,'.$this->categoryId,
            'descripcion' => 'nullable|string|max:500',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'orden' => 'required|integer|min:1|max:999',
            'activo' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'imagen.image' => 'El archivo seleccionado debe ser una imagen válida.',
            'imagen.mimes' => 'La imagen debe estar en formato JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen no debe superar los 2 MB.',
            'orden.min' => 'El orden mínimo es 1.',
            'orden.max' => 'El orden máximo es 999.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'nombre' => 'nombre de la categoría',
            'descripcion' => 'descripción',
            'imagen' => 'imagen de la categoría',
            'orden' => 'orden de aparición',
        ];
    }

    private function eliminarImagenSegura(?string $ruta, int $excludeCategoryId): void
    {
        if (! $ruta) {
            return;
        }

        $usadaPorOtra = Category::where('imagen', $ruta)
            ->where('id', '!=', $excludeCategoryId)
            ->exists();

        if (! $usadaPorOtra && Storage::disk('public')->exists($ruta)) {
            Storage::disk('public')->delete($ruta);
        }
    }

    public function quitarImagen(): void
    {
        $this->imagen = null;
        $this->eliminarImagen = true;
        $this->resetValidation('imagen');
    }

    public function create(): void
    {
        $this->resetForm();
        $this->orden = ((int) Category::max('orden')) + 1;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);

        $this->resetForm();
        $this->categoryId = $category->id;
        $this->nombre = $category->nombre;
        $this->descripcion = $category->descripcion ?? '';
        $this->activo = (bool) $category->activo;
        $this->orden = (int) ($category->orden ?: 1);
        $this->imagenActual = $category->imagen;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nombre' => trim($this->nombre),
            'descripcion' => trim($this->descripcion) !== '' ? trim($this->descripcion) : null,
            'orden' => (int) $this->orden,
            'activo' => $this->activo,
        ];

        if ($this->imagen && ! $this->eliminarImagen) {
            $data['imagen'] = $this->imagen->store('categorias', 'public');
        } elseif ($this->eliminarImagen) {
            $data['imagen'] = null;
        }

        if ($this->categoryId) {
            $category = Category::findOrFail($this->categoryId);

            if ((($this->imagen && ! $this->eliminarImagen) || $this->eliminarImagen) && $category->imagen) {
                $this->eliminarImagenSegura($category->imagen, $category->id);
            }

            $category->update($data);
            session()->flash('mensaje', 'Categoría actualizada.');
        } else {
            Category::create($data);
            session()->flash('mensaje', 'Categoría creada.');
        }

        $this->closeForm();
    }

    public function toggleActivo(int $id): void
    {
        $category = Category::findOrFail($id);
        $category->update(['activo' => ! $category->activo]);
    }

    public function cambiarOrden(int $id, int $delta): void
    {
        $category = Category::findOrFail($id);
        $nuevoOrden = max(1, min(999, ((int) $category->orden) + $delta));
        $category->update(['orden' => $nuevoOrden]);
    }

    public function delete(int $id): void
    {
        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            session()->flash('error', 'No se puede eliminar: tiene zapatillas asociadas.');

            return;
        }

        $this->eliminarImagenSegura($category->imagen, $category->id);
        $category->delete();
        session()->flash('mensaje', 'Categoría eliminada.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm(): void
    {
        $this->reset(['categoryId', 'nombre', 'descripcion', 'imagen', 'imagenActual']);
        $this->eliminarImagen = false;
        $this->orden = 1;
        $this->activo = true;
        $this->resetValidation();
    }

    public function render(): View
    {
        $categories = Category::withCount('products')
            ->where('nombre', 'like', '%'.$this->search.'%')
            ->orderBy('orden')
            ->orderBy('id')
            ->paginate(8);

        $vistaPreviaImagenUrl = '';
        if (! $this->eliminarImagen) {
            if ($this->imagen && $this->imagen->isPreviewable()) {
                $vistaPreviaImagenUrl = $this->imagen->temporaryUrl();
            } elseif ($this->imagenActual) {
                $vistaPreviaImagenUrl = asset('storage/'.$this->imagenActual);
            }
        }

        return view('livewire.category-main', [
            'categories' => $categories,
            'vistaPreviaImagenUrl' => $vistaPreviaImagenUrl,
        ]);
    }
}
