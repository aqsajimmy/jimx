<div>
    <x-slot name="pageTitle">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-white fw-bold">{{ $title }}</h1>
                <p class="text-muted small mb-0">Explore our project showcase with multi-image gallery previews.</p>
            </div>
            <div class="w-25">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control bg-dark text-white border-secondary" placeholder="Search projects...">
                </div>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid" wire:init="loadProjects">
        {{-- Loading Spinner --}}
        <div wire:loading class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading projects...</span>
            </div>
        </div>

        @if ($readyToLoad)
            <div class="row" wire:loading.remove>
                @forelse ($projects as $index => $project)
                    @php
                        $gallery = $project->gallery_images;
                        $galleryCount = count($gallery);
                    @endphp
                    <div class="col-lg-4 col-md-6 mb-4 animate__animated animate__fadeIn"
                        style="--animate-delay: {{ $index * 0.1 }}s"
                        wire:key="project-card-{{ $project->id }}">
                        <div class="card h-100 shadow-sm border-0 bg-dark text-white rounded-4 overflow-hidden position-relative hover-shadow transition">
                            
                            {{-- Header Info --}}
                            <div class="card-header bg-dark border-secondary d-flex align-items-center justify-content-between py-3">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-md rounded-circle me-2 bg-secondary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                        {{ strtoupper(substr($project->author->name ?? 'J', 0, 1)) }}
                                    </span>
                                    <div>
                                        <h6 class="mb-0 fs-sm fw-bold text-white">{{ $project->author->name ?? 'JIMX Developer' }}</h6>
                                        <span class="text-muted fs-xs" style="font-size: 0.75rem;">{{ $project->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                @if ($galleryCount > 1)
                                    <span class="badge bg-primary rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-images me-1"></i> {{ $galleryCount }} Images
                                    </span>
                                @endif
                            </div>

                            {{-- Main Image & Gallery Preview Overlay Trigger --}}
                            <div class="position-relative overflow-hidden cursor-pointer group" wire:click="openGallery({{ $project->id }}, 0)">
                                <img src="{{ $project->image ?? ($gallery[0] ?? '') }}" 
                                     class="card-img-top object-fit-cover w-100 transition" 
                                     style="height: 220px;" 
                                     alt="{{ $project->name }}" />
                                
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 opacity-0 hover-opacity-100 transition">
                                    <span class="btn btn-light rounded-pill px-4 fw-bold shadow">
                                        <i class="fa-solid fa-expand me-2"></i> Preview Gallery
                                    </span>
                                </div>
                            </div>

                            {{-- Thumbnail Strip Preview --}}
                            @if ($galleryCount > 1)
                                <div class="px-3 pt-2 bg-black bg-opacity-25 border-bottom border-secondary d-flex gap-2 overflow-x-auto py-2">
                                    @foreach ($gallery as $imgIndex => $imgUrl)
                                        <img src="{{ $imgUrl }}" 
                                             wire:click.stop="openGallery({{ $project->id }}, {{ $imgIndex }})"
                                             class="rounded border border-secondary object-fit-cover cursor-pointer hover-border-primary transition" 
                                             style="width: 50px; height: 38px;" 
                                             alt="Thumbnail {{ $imgIndex + 1 }}" />
                                    @endforeach
                                </div>
                            @endif

                            {{-- Card Body --}}
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-white mb-2">{{ $project->name }}</h5>
                                <p class="card-text text-muted fs-sm line-clamp-2" style="font-size: 0.875rem;">
                                    {{ $project->description }}
                                </p>
                            </div>

                            {{-- Card Footer --}}
                            <div class="card-footer bg-dark border-secondary pt-3 pb-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <button wire:click="openGallery({{ $project->id }})" class="btn btn-outline-info btn-sm rounded-3">
                                            <i class="fa-solid fa-eye me-1"></i> Gallery
                                        </button>
                                        @if ($project->demo_url)
                                            <a href="{{ $project->demo_url }}" target="_blank" class="btn btn-outline-light btn-sm rounded-3">
                                                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Live Demo
                                            </a>
                                        @endif
                                    </div>
                                    <div class="fw-bold fs-5 text-success">
                                        {{ $project->price > 0 ? 'Rp' . number_format($project->price, 0) : 'Free' }}
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <a href="{{ route('payment.checkout', $project->id) }}" class="btn btn-primary btn-sm rounded-3 fw-bold">
                                        <i class="fa-solid fa-cart-shopping me-1"></i> Get Project
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-dark rounded-4 text-muted">
                            <i class="fa-solid fa-folder-open fa-3x mb-3"></i>
                            <h4>No projects found</h4>
                            <p>Try searching with another keyword.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination Links --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $projects->links() }}
            </div>
        @endif
    </div>

    {{-- Interactive Multi-Image Gallery Modal --}}
    @if ($showGalleryModal && $selectedProject)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.85); backdrop-filter: blur(8px);" wire:key="gallery-modal">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content bg-dark text-white border-secondary rounded-4 shadow-lg overflow-hidden">
                    
                    {{-- Modal Header --}}
                    <div class="modal-header border-secondary py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0">
                                {{ $selectedProject->name }}
                            </h5>
                            <span class="text-muted small">
                                Image {{ $currentImageIndex + 1 }} of {{ count($activeGallery) }}
                            </span>
                        </div>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeGallery"></button>
                    </div>

                    {{-- Modal Body: Big Image Preview & Nav Controls --}}
                    <div class="modal-body p-0 position-relative bg-black d-flex align-items-center justify-content-center" style="min-height: 480px; max-height: 70vh;">
                        
                        @if (count($activeGallery) > 0)
                            <img src="{{ $activeGallery[$currentImageIndex] }}" 
                                 class="img-fluid object-fit-contain w-100 h-100 p-2" 
                                 style="max-height: 65vh; transition: opacity 0.3s ease;" 
                                 alt="Gallery Image Preview">
                            
                            {{-- Previous Button --}}
                            @if (count($activeGallery) > 1)
                                <button wire:click="prevImage" class="btn btn-dark btn-lg rounded-circle position-absolute start-0 ms-3 border-secondary opacity-75 hover-opacity-100 shadow">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>

                                {{-- Next Button --}}
                                <button wire:click="nextImage" class="btn btn-dark btn-lg rounded-circle position-absolute end-0 me-3 border-secondary opacity-75 hover-opacity-100 shadow">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            @endif
                        @else
                            <div class="text-muted p-5 text-center">No images available for preview.</div>
                        @endif

                    </div>

                    {{-- Modal Footer: Thumbnail Strip Selector --}}
                    <div class="modal-footer border-secondary bg-dark px-4 py-3 justify-content-between">
                        @if (count($activeGallery) > 1)
                            <div class="d-flex gap-2 overflow-x-auto py-1">
                                @foreach ($activeGallery as $idx => $img)
                                    <img src="{{ $img }}" 
                                         wire:click="selectImage({{ $idx }})" 
                                         class="rounded cursor-pointer border {{ $idx === $currentImageIndex ? 'border-primary border-3' : 'border-secondary opacity-50' }} object-fit-cover" 
                                         style="width: 64px; height: 48px; transition: all 0.2s ease;" 
                                         alt="Thumbnail {{ $idx + 1 }}">
                                @endforeach
                            </div>
                        @else
                            <div></div>
                        @endif

                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('payment.checkout', $selectedProject->id) }}" class="btn btn-success rounded-3 fw-bold">
                                <i class="fa-solid fa-cart-shopping me-1"></i> Buy {{ $selectedProject->name }}
                            </a>
                            <button type="button" class="btn btn-outline-light rounded-3" wire:click="closeGallery">Close</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
