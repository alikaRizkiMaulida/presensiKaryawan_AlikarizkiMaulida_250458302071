<div>
    <div class="page-header">
        <h3 class="page-title">Tabel User</h3>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">List User</h4>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="" class="form-label">Search</label>
                            <input type="text" class="form-control" placeholder="Search..." wire:model.live="search">
                        </div>

                        <div class="col-md-6">
                            <label for="" class="form-label">Filter User</label>
                            <select class="form-select" wire:model.live="filterRole">
                                <option value="">Semua Role</option>
                                <option value="admin">Admin</option>
                                <option value="karyawan">Karyawan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12 text-end">
                            <a wire:navigate href="{{ route('createKaryawan') }}" class="btn btn-success">Tambah
                                User</a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 70px;">No</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Alamat</th>
                                    <th>Role</th>
                                    <th class="text-center" style="width:150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $row)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->jabatan }}</td>
                                    <td>{{ $row->alamat }}</td>
                                    <td class="text-center">
                                        @if ($row->role === 'admin')
                                        <span class="badge bg-primary">Admin</span>
                                        @else
                                        <span class="badge bg-success">Karyawan</span>
                                        @endif
                                    </td>

                                    <td>
                                        <button wire:click="showDetail({{ $row->id }})"
                                            onclick="$('#showUser').modal('show')"
                                            class="btn btn-sm btn-secondary rounded-pill me-1">
                                            <i class="icon-eye menu-icon text-dark"></i>
                                        </button>

                                        <a href="{{ route('updateKaryawan', $row->id) }}"
                                            class="btn btn-sm btn-warning rounded-pill me-1">
                                            <i class="icon-pencil menu-icon text-dark"></i>
                                        </a>

                                        <button wire:click="confirmDelete({{ $row->id }})"
                                            class="btn btn-sm btn-danger rounded-pill">
                                            <i class="icon-trash menu-icon text-dark"></i>
                                        </button>
                                    </td>
                                </tr>

                                @endforeach
                            </tbody>
                        </table>
                        {{-- modal detail --}}
                        <!-- Modal -->
                        <div class="modal fade" wire:ignore.self id="showUser" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="exampleModalLabel">Detail User</h5> <button
                                            type="button" class="close text-white" data-dismiss="modal"
                                            aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
                                    </div>
                                    <div class="modal-body text-left">
                                        @if ($selectedUser)

                                        <div class="row">
                                            <div class="col-6"> Nama </div>
                                            <div class="col-6"> : {{ $selectedUser->name }} </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6"> Email </div>
                                            <div class="col-6"> : {{
                                                $selectedUser->email
                                                }}</span> </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6"> Alamat </div>
                                            <div class="col-6"> : {{
                                                $selectedUser->alamat
                                                }}</span> </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6"> Jenis Kelamin </div>
                                            <div class="col-6"> :
                                                @if ($selectedUser->jenis_kelamin == 'male')
                                                <span class="badge badge-primary"> {{ $selectedUser->jenis_kelamin }}
                                                </span> @else
                                                <span class="badge badge-danger"> {{ $selectedUser->jenis_kelamin }}
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6"> Jabatan </div>
                                            <div class="col-6"> :
                                                {{$selectedUser->jabatan}}</span> </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6"> Role </div>
                                            <div class="col-6"> : @if ($selectedUser->role == "admin") <span
                                                    class="badge badge-primary"> {{ $selectedUser->role }} </span> @else
                                                <span class="badge badge-success"> {{ $selectedUser->role }} </span>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer"> <button type="button" class="btn btn-secondary btn-sm"
                                            data-dismiss="modal"> <i class="fas fa-times"></i> Tutup</button> </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            {{ $users->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>




</div>