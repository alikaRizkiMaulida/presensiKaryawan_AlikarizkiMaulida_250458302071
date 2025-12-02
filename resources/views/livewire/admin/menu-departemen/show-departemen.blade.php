<div>
    <div class="page-header">
        <h3 class="page-title">Departemen Karyawan</h3>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">List Departemen</h4>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="" class="form-label">Search</label>
                            <input type="text" class="form-control" placeholder="Search..." wire:model.live="search">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12 text-end">
                            <a wire:navigate href="{{ route('departemenCreate') }}" class="btn btn-success">Tambah
                                Departmen</a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 70px;">No</th>
                                    <th>kode departemen</th>
                                    <th>nama departemen</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($departemen as $row)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $row->kd_department}}</td>
                                    <td>{{ $row->name_department}}</td>
                                    <td class="text-center">
                                        <a href="{{ route('departemenEdit', $row->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <button wire:click="confirmDelete({{ $row->id }})"
                                            class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>


                        <div class="mt-3">
                            {{ $departemen->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>




</div>