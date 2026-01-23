<div>
    <div class="page-header mb-4">
        <h3 class="page-title fw-bold mb-0">
            <i class="icon-docs me-2"></i> Pengajuan Izin Karyawan
        </h3>
    </div>

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title mb-4">
                        List Pengajuan Izin Karyawan
                    </h4>
                    <div class="d-flex gap-3 mb-3">
                        <span class="badge bg-warning text-dark">
                            Pending: {{ $permission->where('status', 'pending')->count() }}
                        </span>
                        <span class="badge bg-success">
                            Diterima: {{ $permission->where('status', 'success')->count() }}
                        </span>
                        <span class="badge bg-danger">
                            Ditolak: {{ $permission->where('status', 'reject')->count() }}
                        </span>
                    </div>


                    {{-- FILTER --}}
                    <div class="row mb-4">
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small">
                                Filter Status
                            </label>
                            <select class="form-select form-select-sm" wire:model.live="filterStatus">
                                <option value="">Semua Status</option>
                                <option value="pending">Pending</option>
                                <option value="success">Diterima</option>
                                <option value="reject">Ditolak</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small">Cari Nama Karyawan</label>
                            <input type="text" class="form-control" placeholder="Ketik nama..."
                                wire:model.live.debounce.300ms="search">
                        </div>

                    </div>

                    {{-- TABLE --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" width="60">#</th>
                                    <th>Tanggal</th>
                                    <th>Karyawan</th>
                                    <th>Jenis Izin</th>
                                    <th>Lampiran</th>
                                    <th>Status</th>
                                    <th class="text-center" width="140">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($permission as $row)
                                <tr class="{{ $row->status == 'pending' ? 'table-warning' : '' }}">

                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $row->tanggal_izin }}</td>
                                    <td>{{ $row->user->name }}</td>
                                    <td>{{ $row->jenis_izin }}</td>
                                    <td>
                                        <a href="{{ asset('storage/'.$row->lampiran) }}" target="_blank">
                                            Lihat
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge
                                                {{ $row->status == 'pending' ? 'bg-warning text-dark' :
                                                   ($row->status == 'success' ? 'bg-success' : 'bg-danger') }}">
                                            {{ ucfirst($row->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button wire:click="showDetail({{ $row->id }})"
                                            class="btn btn-sm btn-outline-primary rounded-circle me-1"
                                            title="Proses Izin">
                                            <i class="icon-eye"></i>
                                        </button>
                                        <button wire:click="confirmDelete({{ $row->id }})"
                                            class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                            <i class="icon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Data tidak ditemukan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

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