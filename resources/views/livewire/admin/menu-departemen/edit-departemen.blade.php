<div>
    {{-- <x-layouts.base> --}}
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Form Departmen</h4>
                    <p class="card-description">Edit Data departmen</p>
                    <form class="forms-sample" wire:submit.prevent="update">
                        <input type="hidden" wire:model="id">
                        <div class="form-group">
                            <label>Kode Departmen</label>
                            <input type="text" class="form-control @error('kd_department') is-invalid @enderror"
                                wire:model="kd_department" placeholder="kd_department">
                            @error('kd_department')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Nama Departmen</label>
                            <input type="text" class="form-control @error('name_department') is-invalid @enderror"
                                wire:model="name_department" placeholder="departemen">
                            @error('name_department')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary me-2">update</button>
                        <button class="btn btn-light">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
        {{--
    </x-layouts.base> --}}
</div>