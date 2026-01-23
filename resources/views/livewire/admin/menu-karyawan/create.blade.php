<div>
    <style>
        /* === FORM CARD === */
        .form-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .08);
        }

        /* === FORM HEADER === */
        .form-header {
            border-bottom: 1px solid #eee;
            margin-bottom: 24px;
            padding-bottom: 16px;
        }

        .form-title {
            font-weight: 700;
            font-size: 22px;
        }

        .form-subtitle {
            font-size: 14px;
            color: #6b7280;
        }

        /* === FORM GROUP === */
        .form-group label {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 6px;
            color: #374151;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px 14px;
            border: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 .15rem rgba(99, 102, 241, .25);
        }

        /* === SECTION DIVIDER === */
        .form-section {
            margin-bottom: 28px;
        }

        .form-section-title {
            font-weight: 600;
            font-size: 14px;
            color: #4f46e5;
            margin-bottom: 12px;
        }

        /* === BUTTON === */
        .btn-submit {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            padding: 10px 22px;
            font-weight: 600;
            border-radius: 14px;
            box-shadow: 0 8px 18px rgba(99, 102, 241, .35);
        }

        .btn-submit:hover {
            opacity: .95;
        }

        .btn-cancel {
            border-radius: 14px;
            padding: 10px 22px;
        }
    </style>


    <div class="col-12 grid-margin stretch-card">
        <div class="card form-card">
            <div class="card-body">

                <!-- HEADER -->
                <div class="form-header">
                    <h4 class="form-title">Tambah User</h4>
                    <p class="form-subtitle">Isi data user dengan lengkap dan benar</p>
                </div>

                <form wire:submit.prevent="create">

                    <!-- SECTION: DATA PRIBADI -->
                    <div class="form-section">
                        <div class="form-section-title">👤 Data Pribadi</div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" class="form-control" wire:model="name" placeholder="Nama lengkap">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Jenis Kelamin</label>
                                <select class="form-select" wire:model="jenis_kelamin">
                                    <option value="">-- Pilih --</option>
                                    <option value="male">Laki-Laki</option>
                                    <option value="female">Perempuan</option>
                                </select>
                                @error('jenis_kelamin') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECTION: KONTAK -->
                    <div class="form-section">
                        <div class="form-section-title">📩 Kontak</div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" wire:model="email"
                                    placeholder="email@example.com">
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Password</label>
                                <input type="text" class="form-control" wire:model="password" placeholder="Password">
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECTION: PEKERJAAN -->
                    <div class="form-section">
                        <div class="form-section-title">🏢 Pekerjaan</div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Jabatan</label>
                                <input type="text" class="form-control" wire:model="jabatan" placeholder="Jabatan">
                                @error('jabatan') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Departemen</label>
                                <select class="form-select" wire:model="departmen_id">
                                    <option value="">-- Pilih Departemen --</option>
                                    @foreach ($departmens as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name_department }}</option>
                                    @endforeach
                                </select>
                                @error('departmen_id') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECTION: LAINNYA -->
                    <div class="form-section">
                        <div class="form-section-title">⚙️ Lainnya</div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Role</label>
                                <select class="form-select" wire:model="role">
                                    <option value="admin">Admin</option>
                                    <option value="karyawan">Karyawan</option>
                                </select>
                                @error('role') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Alamat</label>
                                <textarea class="form-control" wire:model="alamat" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- ACTION -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-cancel">Cancel</button>
                        <button type="submit" class="btn btn-submit text-white">Simpan Data</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>