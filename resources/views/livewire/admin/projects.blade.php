<div>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h3 mb-0 text-white fw-bold">Admin Dashboard &bull; Projects</h2>
                <p class="text-muted small mb-0">Manage projects, uploads, and multi-image gallery previews.</p>
            </div>
            <div>
                <button wire:click="openCreateModal" class="btn btn-primary rounded-3 fw-bold shadow-sm">
                    <i class="fa-solid fa-plus me-1"></i> Add New Project
                </button>
            </div>
        </div>
    </x-slot>

    {{-- Flash Notifications --}}
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-25 border-success text-white rounded-3 mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('message') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Dashboard Metric Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card bg-dark border-secondary text-white rounded-4 h-100 shadow-sm">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-25 text-primary p-3 me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="fa-solid fa-layer-group fa-xl"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Projects</span>
                        <h3 class="mb-0 fw-bold">{{ number_format($stats['total']) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card bg-dark border-secondary text-white rounded-4 h-100 shadow-sm">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-25 text-success p-3 me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="fa-solid fa-circle-check fa-xl"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Active Items</span>
                        <h3 class="mb-0 fw-bold">{{ number_format($stats['active']) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card bg-dark border-secondary text-white rounded-4 h-100 shadow-sm">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-circle bg-info bg-opacity-25 text-info p-3 me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="fa-solid fa-download fa-xl"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Downloads</span>
                        <h3 class="mb-0 fw-bold">{{ number_format($stats['downloads']) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card bg-dark border-secondary text-white rounded-4 h-100 shadow-sm">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-25 text-warning p-3 me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="fa-solid fa-sack-dollar fa-xl"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Catalog Value</span>
                        <h3 class="mb-0 fw-bold">Rp{{ number_format($stats['revenue'], 0) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Action Bar --}}
    <div class="card bg-dark border-secondary text-white rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-black border-secondary text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control bg-black text-white border-secondary" placeholder="Search projects by name or description...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select wire:model.live="selectedCategory" class="form-select bg-black text-white border-secondary">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select wire:model.live="statusFilter" class="form-select bg-black text-white border-secondary">
                        <option value="">All Status</option>
                        <option value="1">Active Only</option>
                        <option value="0">Inactive Only</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <a href="{{ route('portal.projects') }}" target="_blank" class="btn btn-outline-info w-100 rounded-3">
                        <i class="fa-solid fa-globe me-1"></i> View Live Site
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card bg-dark border-secondary text-white rounded-4 shadow-sm overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead class="table-black border-secondary text-muted text-uppercase fs-xs">
                    <tr>
                        <th class="ps-3" style="width: 50px;">#</th>
                        <th style="width: 140px;">Cover & Gallery</th>
                        <th>Project Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Downloads</th>
                        <th>Status</th>
                        <th class="pe-3 text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $index => $item)
                        @php
                            $galleryList = $item->gallery_images;
                            $count = count($galleryList);
                        @endphp
                        <tr wire:key="row-{{ $item->id }}">
                            <td class="ps-3 text-muted fs-sm">{{ $projects->firstItem() + $index }}</td>
                            <td>
                                <div class="position-relative d-inline-block">
                                    <img src="{{ $item->image ?? ($galleryList[0] ?? '') }}" class="rounded-3 border border-secondary object-fit-cover" style="width: 110px; height: 68px;" alt="{{ $item->name }}">
                                    @if ($count > 1)
                                        <span class="position-absolute bottom-0 end-0 badge bg-primary rounded-pill m-1 opacity-90 shadow-sm" style="font-size: 0.65rem;">
                                            <i class="fa-solid fa-images"></i> {{ $count }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-white fs-6">{{ $item->name }}</div>
                                <span class="text-muted fs-xs line-clamp-1" style="font-size: 0.8rem;">{{ $item->description }}</span>
                                <div class="text-secondary fs-xs mt-1">Slug: <code class="text-info">{{ $item->slug }}</code></div>
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-50 text-white rounded-pill px-3 py-1">
                                    {{ $item->categories->name ?? 'General' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    {{ $item->price > 0 ? 'Rp' . number_format($item->price, 0) : 'Free' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-dark border border-secondary text-info rounded-pill px-3 py-1">
                                    <i class="fa-solid fa-download me-1"></i> {{ number_format($item->downloads) }}
                                </span>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input cursor-pointer" type="checkbox" role="switch" 
                                           wire:click="toggleStatus({{ $item->id }})" 
                                           {{ $item->status === 1 ? 'checked' : '' }}>
                                    <label class="form-check-label fs-xs {{ $item->status === 1 ? 'text-success fw-bold' : 'text-muted' }}">
                                        {{ $item->status === 1 ? 'Active' : 'Inactive' }}
                                    </label>
                                </div>
                            </td>
                            <td class="pe-3 text-end">
                                <div class="btn-group btn-group-sm">
                                    <button wire:click="openEditModal({{ $item->id }})" class="btn btn-outline-warning" title="Edit Project">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button wire:click="confirmDelete({{ $item->id }})" class="btn btn-outline-danger" title="Delete Project">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fa-2x mb-2 d-block"></i>
                                No projects found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($projects->hasPages())
            <div class="card-footer bg-dark border-secondary p-3">
                {{ $projects->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Project Modal --}}
    @if ($showFormModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.8); backdrop-filter: blur(5px);" wire:key="admin-project-modal">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content bg-dark text-white border-secondary rounded-4 shadow-lg">
                    
                    <div class="modal-header border-secondary px-4 py-3">
                        <h5 class="modal-title fw-bold text-white">
                            <i class="fa-solid {{ $isEditing ? 'fa-pen-to-square text-warning' : 'fa-plus text-primary' }} me-2"></i>
                            {{ $isEditing ? 'Edit Project' : 'Create New Project' }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeFormModal"></button>
                    </div>

                    <div class="modal-body px-4 py-3">
                        <form wire:submit.prevent="saveProject">
                            <div class="row g-3">
                                
                                {{-- Project Name --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white small">Project Name <span class="text-danger">*</span></label>
                                    <input type="text" wire:model.live="name" class="form-control bg-black text-white border-secondary @error('name') is-invalid @enderror" placeholder="e.g. Portfolio Template">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Slug --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white small">URL Slug <span class="text-danger">*</span></label>
                                    <input type="text" wire:model="slug" class="form-control bg-black text-white border-secondary @error('slug') is-invalid @enderror" placeholder="portfolio-template">
                                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Category & Price --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white small">Category <span class="text-danger">*</span></label>
                                    <select wire:model="category_id" class="form-select bg-black text-white border-secondary @error('category_id') is-invalid @enderror">
                                        <option value="0">Select Category</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white small">Price (IDR) <span class="text-danger">*</span></label>
                                    <input type="number" wire:model="price" class="form-control bg-black text-white border-secondary @error('price') is-invalid @enderror" placeholder="0">
                                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Description --}}
                                <div class="col-12">
                                    <label class="form-label fw-bold text-white small">Description <span class="text-danger">*</span></label>
                                    <textarea wire:model="description" rows="3" class="form-control bg-black text-white border-secondary @error('description') is-invalid @enderror" placeholder="Enter detailed project description..."></textarea>
                                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Demo URL & Status --}}
                                <div class="col-md-8">
                                    <label class="form-label fw-bold text-white small">Demo URL</label>
                                    <input type="url" wire:model="demo_url" class="form-control bg-black text-white border-secondary" placeholder="https://demo.example.com">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-white small">Status</label>
                                    <select wire:model="status" class="form-select bg-black text-white border-secondary">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                                <hr class="border-secondary my-3">

                                {{-- Main Cover Image --}}
                                <div class="col-12">
                                    <label class="form-label fw-bold text-white small">Main Cover Image</label>
                                    <input type="file" wire:model="coverImageFile" class="form-control bg-black text-white border-secondary" accept="image/*">
                                    <div wire:loading wire:target="coverImageFile" class="text-info fs-xs mt-1">Uploading cover image...</div>
                                    @if ($coverImageFile)
                                        <div class="mt-2">
                                            <span class="fs-xs text-muted d-block mb-1">New Cover Preview:</span>
                                            <img src="{{ $coverImageFile->temporaryUrl() }}" class="rounded-3 border border-secondary object-fit-cover" style="max-height: 140px;">
                                        </div>
                                    @endif
                                </div>

                                {{-- Multi-Image Gallery Upload Section --}}
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label fw-bold text-white small mb-0">
                                            Project Gallery Images (Upload Multiple)
                                        </label>
                                        <span class="badge bg-primary rounded-pill fs-xs">Multi-Upload Enabled</span>
                                    </div>
                                    <input type="file" wire:model="galleryFiles" multiple class="form-control bg-black text-white border-secondary" accept="image/*">
                                    <div wire:loading wire:target="galleryFiles" class="text-info fs-xs mt-1">Uploading gallery files...</div>

                                    {{-- Existing Gallery Images --}}
                                    @if (!empty($existingGallery))
                                        <div class="mt-3">
                                            <span class="fs-xs text-muted d-block mb-1">Current Saved Gallery Images:</span>
                                            <div class="d-flex gap-2 flex-wrap">
                                                @foreach ($existingGallery as $gIdx => $gUrl)
                                                    <div class="position-relative d-inline-block" wire:key="exist-img-{{ $gIdx }}">
                                                        <img src="{{ $gUrl }}" class="rounded-3 border border-secondary object-fit-cover" style="width: 90px; height: 65px;">
                                                        <button type="button" wire:click="removeExistingGalleryImage({{ $gIdx }})" class="position-absolute top-0 end-0 btn btn-danger btn-sm p-0 rounded-circle m-1" style="width: 20px; height: 20px; line-height: 1;" title="Remove image">
                                                            &times;
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Temporary Uploaded Gallery Files Preview --}}
                                    @if (!empty($galleryFiles))
                                        <div class="mt-3">
                                            <span class="fs-xs text-info d-block mb-1">Newly Selected Uploads (Pending Save):</span>
                                            <div class="d-flex gap-2 flex-wrap">
                                                @foreach ($galleryFiles as $tIdx => $tFile)
                                                    @if ($tFile)
                                                        <div class="position-relative d-inline-block" wire:key="temp-img-{{ $tIdx }}">
                                                            <img src="{{ $tFile->temporaryUrl() }}" class="rounded-3 border border-info object-fit-cover" style="width: 90px; height: 65px;">
                                                            <button type="button" wire:click="removeTempGalleryFile({{ $tIdx }})" class="position-absolute top-0 end-0 btn btn-danger btn-sm p-0 rounded-circle m-1" style="width: 20px; height: 20px; line-height: 1;" title="Remove image">
                                                                &times;
                                                            </button>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>

                            </div>

                            <div class="modal-footer border-secondary px-0 pb-0 mt-4">
                                <button type="button" class="btn btn-outline-light rounded-3" wire:click="closeFormModal">Cancel</button>
                                <button type="submit" class="btn btn-primary rounded-3 fw-bold">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> {{ $isEditing ? 'Update Project' : 'Save Project' }}
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.85);" wire:key="delete-modal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border-danger rounded-4 shadow-lg text-center p-4">
                    <div class="text-danger mb-3">
                        <i class="fa-solid fa-triangle-exclamation fa-4x"></i>
                    </div>
                    <h4 class="fw-bold text-white">Delete Project?</h4>
                    <p class="text-muted fs-sm">Are you sure you want to delete this project? This action cannot be undone.</p>
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-outline-light rounded-3 px-4" wire:click="$set('showDeleteModal', false)">Cancel</button>
                        <button type="button" class="btn btn-danger rounded-3 px-4 fw-bold" wire:click="deleteProject">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
