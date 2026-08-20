<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0 text-white fw-bold">
                {{ __('Admin Overview') }}
            </h2>
            <a href="{{ route('admin.projects') }}" class="btn btn-primary rounded-3 fw-bold">
                <i class="fa-solid fa-folder-open me-1"></i> Manage Projects
            </a>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark text-white border-secondary rounded-4 p-3 shadow-sm h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 bg-primary bg-opacity-25 text-primary rounded-3 me-3">
                            <i class="fa-solid fa-folder-open fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Projects & Gallery</h5>
                            <span class="text-muted small">Manage items & gallery previews</span>
                        </div>
                    </div>
                    <p class="text-muted small mb-4">Add projects, upload cover & multi-image gallery previews, adjust prices, and publish live items.</p>
                    <a href="{{ route('admin.projects') }}" class="btn btn-outline-primary rounded-3 w-100 mt-auto fw-bold">
                        Open Projects Admin <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark text-white border-secondary rounded-4 p-3 shadow-sm h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 bg-success bg-opacity-25 text-success rounded-3 me-3">
                            <i class="fa-solid fa-eye fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Public Portal Showcase</h5>
                            <span class="text-muted small">View live site projects</span>
                        </div>
                    </div>
                    <p class="text-muted small mb-4">Experience the user-facing project gallery showcase with interactive image lightboxes.</p>
                    <a href="{{ route('portal.projects') }}" target="_blank" class="btn btn-outline-success rounded-3 w-100 mt-auto fw-bold">
                        Visit /projects <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark text-white border-secondary rounded-4 p-3 shadow-sm h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 bg-info bg-opacity-25 text-info rounded-3 me-3">
                            <i class="fa-solid fa-user-gear fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Account Profile</h5>
                            <span class="text-muted small">Manage account settings</span>
                        </div>
                    </div>
                    <p class="text-muted small mb-4">Update your administrative profile details, password, and security preferences.</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-info rounded-3 w-100 mt-auto fw-bold">
                        Edit Profile <i class="fa-solid fa-gear ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
