<div>
    <div class="page-header">
        <h3 class="page-title">Pengajuan Izin Karyawan</h3>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">List Pengajuan Izin Karyawan</h4>

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label for="" class="form-label">Filter Status</label>
                            <select class="form-select" wire:model.live="filterStatus">
                                <option value="">-- Status --</option>
                                <option value="pending">pending</option>
                                <option value="success">Sukses</option>
                                <option value="reject">Ditolak</option>
                            </select>
                        </div>
                    </div>


                    <div class="table-responsive">
                        <table class="table table-striped align-middle table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 70px;">No</th>
                                    <th>Tanggal Izin</th>
                                    <th>Nama Karyawan</th>
                                    <th>jenis izin</th>
                                    <th>lampiran</th>
                                    <th>status</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permission as $row)
                                <tr>
                                    <td class="text-center" style="width: 70px;">{{ $loop->iteration }}</td>
                                    <td>{{ $row->tanggal_izin}}</td>
                                    <td>{{ $row->user->name }}</td>
                                    <td>{{ $row->jenis_izin}}</td>
                                    <td><a href="{{ asset('storage/'.$row->lampiran) }}" target="_blank">Lihat
                                            Lampiran</a></td>
                                    <td>

                                        @if($row->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif ($row->status == 'success')
                                        <span class="badge bg-success text-dark">Diterima</span>
                                        @elseif ($row->status == 'reject')
                                        <span class="badge bg-danger text-dark">ditolak</span>
                                        @else
                                        <span class="badge bg-secondary text-dark">{{ $row->status }}</span>
                                        @endif

                                    </td>
                                    <td class="text-center">
                                        <button wire:click="showDetail({{ $row->id }})"
                                            class="btn btn-sm btn-outline-primary rounded-pill me-1" title="replay">
                                            <i class="fa fa-reply menu-icon text-dark" aria-hidden="true"></i>
                                        </button>
                                        <button wire:click="confirmDelete({{ $row->id }})"
                                            class="btn btn-sm btn-outline-danger rounded-pill me-1" title="hapus">
                                            <i class="icon-trash menu-icon text-dark"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Modal --}}
                        <div class="modal fade" wire:ignore.self id="showIzin" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">

                                    <div class="modal-header bg-warning text-black">
                                        <h5 class="modal-title">Izin Karyawan</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        @if($selectedIzin)
                                        <form wire:submit.prevent="updateStatus">

                                            <div class="row mb-3">
                                                <label class="col-4">Status</label>
                                                <div class="col-8">
                                                    <select wire:model="status" class="form-select">
                                                        <option value="pending">Pending</option>
                                                        <option value="success">Diterima</option>
                                                        <option value="reject">Ditolak</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-warning btn-sm">
                                                    Update Status
                                                </button>
                                            </div>

                                        </form>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="mt-3">
                            {{ $permission->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- script modal --}}
    <script>
        // Buka modal
    window.addEventListener('open-izin-modal', () => {
        $('#showIzin').modal('show');
    });

    // Tutup modal
    window.addEventListener('close-izin-modal', () => {
        $('#showIzin').modal('hide');
    });
    </script>


</div>
