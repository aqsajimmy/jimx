<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
#[Title('Admin Projects Management')]
class Projects extends Component
{
    use WithPagination, WithFileUploads;

    public string $paginationTheme = 'bootstrap';

    // Search & Filter
    public string $search = '';
    public string $selectedCategory = '';
    public string $statusFilter = '';

    // Form Modal State
    public bool $showFormModal = false;
    public bool $isEditing = false;
    public ?int $editingProjectId = null;

    // Form Fields
    public string $name = '';
    public string $slug = '';
    public string $description = '';
    public string $price = '0';
    public string $demo_url = '';
    public string $file_name = '';
    public string $file_url = '';
    public int $category_id = 0;
    public int $status = 1;

    // File Upload Inputs
    public $coverImageFile = null;
    public array $galleryFiles = [];

    // Existing Gallery URLs (for editing)
    public array $existingGallery = [];

    // Delete Modal State
    public bool $showDeleteModal = false;
    public ?int $deletingProjectId = null;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:templates,slug,' . ($this->editingProjectId ?? 'NULL'),
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'demo_url' => 'nullable|url',
            'file_url' => 'nullable|string',
            'status' => 'required|in:0,1',
            'coverImageFile' => 'nullable|image|max:10240', // 10MB max
            'galleryFiles.*' => 'nullable|image|max:10240', // 10MB max per image
        ];
    }

    public function updatedName($value): void
    {
        if (!$this->isEditing) {
            $this->slug = Str::slug($value);
        }
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetForm();
        $project = Template::findOrFail($id);

        $this->editingProjectId = $project->id;
        $this->name = $project->name;
        $this->slug = $project->slug;
        $this->description = $project->description ?? '';
        $this->price = (string) $project->price;
        $this->demo_url = $project->demo_url ?? '';
        $this->file_name = $project->file_name ?? '';
        $this->file_url = $project->file_url ?? '';
        $this->category_id = $project->category_id;
        $this->status = $project->status;
        $this->existingGallery = $project->gallery_images;

        $this->isEditing = true;
        $this->showFormModal = true;
    }

    public function removeExistingGalleryImage(int $index): void
    {
        if (isset($this->existingGallery[$index])) {
            unset($this->existingGallery[$index]);
            $this->existingGallery = array_values($this->existingGallery);
        }
    }

    public function removeTempGalleryFile(int $index): void
    {
        if (isset($this->galleryFiles[$index])) {
            unset($this->galleryFiles[$index]);
            $this->galleryFiles = array_values($this->galleryFiles);
        }
    }

    public function saveProject(): void
    {
        $this->validate();

        $galleryUrls = $this->existingGallery;

        // Process newly uploaded gallery files
        if (!empty($this->galleryFiles)) {
            foreach ($this->galleryFiles as $file) {
                if ($file) {
                    $path = $file->store('projects/gallery', 'public');
                    $galleryUrls[] = Storage::url($path);
                }
            }
        }

        // Process cover image
        $coverUrl = null;
        if ($this->coverImageFile) {
            $path = $this->coverImageFile->store('projects/covers', 'public');
            $coverUrl = Storage::url($path);
        }

        $firstCategory = Category::first();
        $catId = $this->category_id > 0 ? $this->category_id : ($firstCategory->id ?? 1);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug ?: Str::slug($this->name),
            'description' => $this->description,
            'price' => (int) $this->price,
            'category_id' => $catId,
            'demo_url' => $this->demo_url ?: null,
            'file_name' => $this->file_name ?: Str::slug($this->name) . '.zip',
            'file_url' => $this->file_url ?: 'https://example.com/' . Str::slug($this->name) . '.zip',
            'status' => $this->status,
            'gallery' => array_values($galleryUrls),
            'author_id' => auth()->id() ?? 1,
        ];

        if ($coverUrl) {
            $data['image'] = $coverUrl;
        } elseif (empty($this->editingProjectId)) {
            $data['image'] = $galleryUrls[0] ?? "https://placehold.co/800x500/6E5DC6/white?text=Main+Cover";
        }

        if ($this->isEditing && $this->editingProjectId) {
            $project = Template::findOrFail($this->editingProjectId);
            $project->update($data);
            session()->flash('message', 'Project updated successfully!');
        } else {
            Template::create($data);
            session()->flash('message', 'Project created successfully!');
        }

        $this->closeFormModal();
    }

    public function toggleStatus(int $id): void
    {
        $project = Template::findOrFail($id);
        $project->status = $project->status === 1 ? 0 : 1;
        $project->save();
        session()->flash('message', 'Project status toggled.');
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingProjectId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteProject(): void
    {
        if ($this->deletingProjectId) {
            Template::destroy($this->deletingProjectId);
            session()->flash('message', 'Project deleted successfully.');
        }

        $this->showDeleteModal = false;
        $this->deletingProjectId = null;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->editingProjectId = null;
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->price = '0';
        $this->demo_url = '';
        $this->file_name = '';
        $this->file_url = '';
        $this->category_id = Category::first()->id ?? 0;
        $this->status = 1;
        $this->coverImageFile = null;
        $this->galleryFiles = [];
        $this->existingGallery = [];
        $this->resetValidation();
    }

    public function render()
    {
        $query = Template::with(['author', 'categories']);

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedCategory !== '') {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }

        $projects = $query->latest()->paginate(10);

        // Compute dashboard metrics
        $totalProjects = Template::count();
        $activeProjects = Template::where('status', 1)->count();
        $totalDownloads = Template::sum('downloads');
        $totalValue = Template::sum('price');

        $categories = Category::all();

        return view('livewire.admin.projects', [
            'projects' => $projects,
            'categories' => $categories,
            'stats' => [
                'total' => $totalProjects,
                'active' => $activeProjects,
                'downloads' => $totalDownloads,
                'revenue' => $totalValue,
            ],
        ]);
    }
}
