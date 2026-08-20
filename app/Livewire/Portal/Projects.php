<?php

namespace App\Livewire\Portal;

use App\Models\Template;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;

class Projects extends Component
{
    use WithPagination, WithFileUploads;

    public string $paginationTheme = 'bootstrap';
    public string $title = 'Projects Gallery';
    public string $search = '';
    public bool $readyToLoad = false;

    // Gallery Modal State
    public ?Template $selectedProject = null;
    public array $activeGallery = [];
    public int $currentImageIndex = 0;
    public bool $showGalleryModal = false;

    #[Title('Projects Showcase & Gallery')]

    public function loadProjects(): void
    {
        $this->readyToLoad = true;
    }

    public function openGallery(int $projectId, int $startIndex = 0): void
    {
        $project = Template::with(['author', 'categories'])->find($projectId);

        if (!$project) {
            return;
        }

        $this->selectedProject = $project;
        $this->activeGallery = $project->gallery_images;
        $this->currentImageIndex = isset($this->activeGallery[$startIndex]) ? $startIndex : 0;
        $this->showGalleryModal = true;
    }

    public function closeGallery(): void
    {
        $this->showGalleryModal = false;
        $this->selectedProject = null;
        $this->activeGallery = [];
        $this->currentImageIndex = 0;
    }

    public function nextImage(): void
    {
        if (count($this->activeGallery) > 0) {
            $this->currentImageIndex = ($this->currentImageIndex + 1) % count($this->activeGallery);
        }
    }

    public function prevImage(): void
    {
        if (count($this->activeGallery) > 0) {
            $this->currentImageIndex = ($this->currentImageIndex - 1 + count($this->activeGallery)) % count($this->activeGallery);
        }
    }

    public function selectImage(int $index): void
    {
        if (isset($this->activeGallery[$index])) {
            $this->currentImageIndex = $index;
        }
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

        return view('livewire.portal.projects', [
            'projects' => $this->readyToLoad
                ? $query->latest()->paginate(6)
                : collect(),
        ]);
    }
}
