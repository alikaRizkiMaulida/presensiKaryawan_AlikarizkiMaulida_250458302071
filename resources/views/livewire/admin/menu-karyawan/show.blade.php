<div>
    <style>
        /* === GLOBAL LOOK === */
        .page-title {
            font-weight: 700;
            letter-spacing: .3px;
        }

        /* === STAT CARDS === */
        .stat-card {
            background: #fff;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .05);
            display: flex;
            align-items: center;
            gap: 14px;
            transition: .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
        }

        .bg-indigo {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
        }

        .bg-emerald {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .bg-amber {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
        }

        /* === AVATAR INISIAL === */
        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            box-shadow: 0 6px 16px rgba(99, 102, 241, .35);
            flex-shrink: 0;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-sub {
            font-size: 12px;
            color: #6b7280;
        }

        /* === PREMIUM HEADER === */
        .dashboard-header {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            border-radius: 22px;
            padding: 28px 32px;
            color: #fff;
            box-shadow: 0 20px 40px rgba(99, 102, 241, .35);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::after {
            content: '';
            position: absolute;
            top: -40%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, .12);
            border-radius: 50%;
        }

        .dashboard-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .dashboard-subtitle {
            font-size: 14px;
            opacity: .9;
        }

        /* === HEADER BUTTON === */
        .btn-header {
            background: #fff;
            color: #4f46e5;
            font-weight: 600;
            border-radius: 14px;
            padding: 10px 18px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .15);
        }

        .btn-header:hover {
            background: #eef2ff;
            color: #4338ca;
        }

        /* === SMALL STATS CHIP (OPTIONAL) === */
        .header-chip {
            background: rgba(255, 255, 255, .2);
            border-radius: 12px;
            padding: 6px 12px;
            font-size: 13px;
        }


        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
        }

        /* === HEADER CARD === */
        .card-title {
            font-weight: 600;
            margin-bottom: 0;
        }

        /* === FILTER BOX === */
        .filter-box {
            background: linear-gradient(135deg, #f8f9ff, #eef2ff);
            border-radius: 14px;
            padding: 16px;
        }

        /* === INPUT & SELECT === */
        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1px solid #e0e0e0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .25);
        }

        /* === TABLE === */
        /* === TABLE ROW INTERACTION === */
        .table tbody tr {
            position: relative;
            margin-bottom: 10px;
        }

        .table tbody tr td {
            background: #fff;
            padding: 14px 16px;
        }

        .table tbody tr td:first-child {
            border-top-left-radius: 14px;
            border-bottom-left-radius: 14px;
        }

        .table tbody tr td:last-child {
            border-top-right-radius: 14px;
            border-bottom-right-radius: 14px;
        }

        .table tbody tr::before {
            /* content: ''; */
            /* position: absolute; */
            inset: 0;
            border-radius: 14px;
            background: linear-gradient(90deg,
                    rgba(99, 102, 241, .08),
                    rgba(59, 130, 246, .04),
                    transparent);
            opacity: 0;
            transition: .2s ease;
            pointer-events: none;
        }

        .table tbody tr:hover::before {
            opacity: 1;
        }


        .table tbody tr:hover .btn-action {
            transform: scale(1.08);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .15);
        }

        /* === ACTION BUTTON EFFECT === */
        .btn-action {
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
        }

        /* === PREMIUM TABLE HEADER === */
        .table thead {
            position: sticky;
            top: 0;
            z-index: 2;
            display: table-header-group;
        }

        .table thead th {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #e5e7eb;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 14px 16px;
            border: none;
        }

        .table thead th {
            cursor: pointer;
            transition: background .15s ease;
        }

        /* FIX HEADER MIRING */
        .table thead tr {
            background: linear-gradient(135deg, #1e293b, #334155);
            overflow: hidden;
        }

        .table thead th {
            background: transparent !important;
        }

        .table thead th:hover {
            background: linear-gradient(135deg, #334155, #475569);
        }


        /* Divider halus antar kolom */
        .table thead th:not(:last-child) {
            border-right: 1px solid rgba(255, 255, 255, .08);
        }

        /* Rounded corner header */
        .table thead th:first-child {
            border-top-left-radius: 14px;
        }

        .table thead th:last-child {
            border-top-right-radius: 14px;
        }


        .table td {
            vertical-align: middle;
            border: none;
            font-size: 14px;
        }

        /* === BADGE === */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* === ACTION BUTTON === */
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            padding: 0;
        }

        /* === MODAL === */
        .modal-content {
            border-radius: 18px;
            border: none;
        }

        .modal-header {
            border-bottom: none;
        }

        .modal-body .row {
            border-bottom: 1px dashed #eee;
            padding-bottom: 8px;
        }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {

            .table td,
            .table th {
                white-space: normal;
            }
        }
    </style>


    <div class="dashboard-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="dashboard-title">Manajemen User</h2>
                <p class="dashboard-subtitle mb-2">
                    Kelola data admin dan karyawan secara terpusat
                </p>

                <div class="d-flex gap-2 flex-wrap">
                    <div class="header-chip">
                        👤 Total User: {{ $users->total() }}
                    </div>
                    <div class="header-chip">
                        🏢 Departemen Aktif
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a wire:navigate href="{{ route('createKaryawan') }}" class="btn btn-header">
                    + Tambah User
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-indigo">
                    👤
                </div>
                <div>
                    <div class="stat-label">Total User</div>
                    <div class="stat-value">{{ $users->total() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-emerald">
                    🛡️
                </div>
                <div>
                    <div class="stat-label">Admin</div>
                    <div class="stat-value">
                        {{ $users->where('role','admin')->count() }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-amber">
                    👨‍💼
                </div>
                <div>
                    <div class="stat-label">Karyawan</div>
                    <div class="stat-value">
                        {{ $users->where('role','karyawan')->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <div class="filter-box mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small">Role</label>
                                <select class="form-select" wire:model.live="filterRole">
                                    <option value="">Semua Role</option>
                                    <option value="admin">Admin</option>
                                    <option value="karyawan">Karyawan</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small">Departemen</label>
                                <select class="form-select" wire:model.live="filterDepartmen">
                                    <option value="">Semua Departmen</option>
                                    @foreach ($departmens as $d)
                                    <option value="{{ $d->id }}">{{ $d->name_department }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small">Search</label>
                                <input type="text" class="form-control" placeholder="Cari user..."
                                    wire:model.live="search">
                            </div>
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
                                    <th class="text-center" style="width:120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $row)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar">
                                                {{ strtoupper(substr($row->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <div class="user-name">{{ $row->name }}</div>
                                                <div class="user-sub">{{ $row->email ?? 'User aktif' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">{{ $row->jabatan }}</td>
                                    <td class="text-center">{{ $row->alamat }}</td>
                                    <td class="text-center">
                                        @if ($row->role === 'admin')
                                        <span class="badge bg-primary">Admin</span>
                                        @else
                                        <span class="badge bg-success">Karyawan</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <button wire:click="showDetail({{ $row->id }})"
                                            onclick="$('#showUser').modal('show')"
                                            class="btn btn-light btn-action me-1">
                                            <i class="icon-eye"></i>
                                        </button>

                                        <a href="{{ route('updateKaryawan', $row->id) }}"
                                            class="btn btn-sm btn-warning rounded-pill me-1"> <i
                                                class="icon-pencil menu-icon text-dark"></i> </a>

                                        <button wire:click="confirmDelete({{ $row->id }})"
                                            class="btn btn-danger btn-action">
                                            <i class="icon-trash"></i>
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
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title" id="exampleModalLabel">Detail User</h5> <button
                                            type="button" class="close text-white" data-dismiss="modal"
                                            aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
                                    </div>
                                    <div class="modal-body text-left">
                                        @if ($selectedUser)

                                        <div class="row mb-2">
                                            <div class="col-6">Nama</div>
                                            <div class="col-6">: {{ $selectedUser->name }}</div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-6">Email</div>
                                            <div class="col-6">: {{ $selectedUser->email }}</div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-6">Alamat</div>
                                            <div class="col-6">: {{ $selectedUser->alamat }}</div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-6">Jenis Kelamin</div>
                                            <div class="col-6">:
                                                @if ($selectedUser->jenis_kelamin == 'male')
                                                <span class="badge bg-primary">Laki-Laki</span>
                                                @else
                                                <span class="badge bg-danger">Perempuan</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-6">Jabatan</div>
                                            <div class="col-6">: {{ $selectedUser->jabatan }}</div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-6">Role</div>
                                            <div class="col-6">:
                                                @if ($selectedUser->role == 'admin')
                                                <span class="badge bg-primary">Admin</span>
                                                @else
                                                <span class="badge bg-success">Karyawan</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if ($selectedDepartmen)
                                        <div class="row mb-2">
                                            <div class="col-6">Departemen</div>
                                            <div class="col-6">: {{ $selectedDepartmen->name_department }}</div>
                                        </div>
                                        @endif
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