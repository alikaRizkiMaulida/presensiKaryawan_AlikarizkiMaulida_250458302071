{{-- <x-layouts.base> --}}
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Form Data User</h4>
                <p class="card-description">Tambah Data user</p>
                <form class="forms-sample" wire:submit.prevent="create">
                    <div class="form-group">
                        <label for="exampleInputName1">Nama Lengkap</label>
                        <input type="text" class="form-control" id="exampleInputName1" wire:model="name"
                            placeholder="Name">
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="exampleSelectGender">Jenis Kelamin</label>
                        <select class="form-select" id="exampleSelectGender" wire:model="jenis_kelamin">
                            <option required>-- jenis kelamin --</option>
                            <option value="male">Laki-Laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleTextarea1">alamat</label>
                        <textarea class="form-control" id="exampleTextarea1" wire:model="alamat" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword4">jabatan</label>
                        <input type="text" class="form-control" id="exampleInputPassword4" wire:model="jabatan"
                            placeholder="jabatan">
                        @error('jabatan')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputCity1">Email</label>
                        <input type="email" class="form-control" id="exampleInputCity1" wire:model="email"
                            placeholder="Location">
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail3">password</label>
                        <input type="text" class="form-control" id="exampleInputEmail3" wire:model="password"
                            placeholder="password">
                        @error('password')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleSelectGender">Role</label>
                        <select class="form-select" id="exampleSelectGender" wire:model="role">
                            <option value="admin">Admin</option>
                            <option value="karyawan">Karyawan</option>
                        </select>
                        @error('role')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Departemen</label>
                        <select class="form-select @error('departmen_id') is-invalid @enderror"
                            wire:model="departmen_id">
                            <option value="">-- Pilih Departemen --</option>
                            @foreach ($departmens as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name_department }}</option>
                            @endforeach
                        </select>
                        @error('departmen_id')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>
                </form>
            </div>
        </div>
    </div>
    {{--
</x-layouts.base> --}}