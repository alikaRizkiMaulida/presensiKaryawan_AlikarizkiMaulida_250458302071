<div>
    <div wire:poll.1000ms="updateTime">
        <h2>
            {{ $now->setTimezone('Asia/Jakarta')->format('d M Y H:i:s') }}
        </h2>
    </div>

    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Form Pengajuan Izin</h4>
                <p class="card-description">{{ auth()->user()->name }}</p>
                <form class="forms-sample" wire:submit.prevent="create">
                    <div class="form-group">
                        <label>Nama Karyawan</label>
                        <input type="text" class="form-control @error('user_id') is-invalid @enderror" wire:model="name"
                            value="{{ auth()->user()->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label>Tanggal Izin</label>
                                <input type="date" class="form-control @error('tanggal_izin') is-invalid @enderror"
                                    wire:model="tanggal_izin" placeholder="tanggal_izin">
                                @error('tanggal_izin')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Tanggal Masuk</label>
                                <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                                    wire:model="tanggal_masuk" placeholder="tanggal_masuk">
                                @error('tanggal_masuk')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Lampiran</label>
                        <input type="file" class="form-control @error('lampiran') is-invalid @enderror"
                            wire:model="lampiran" accept=".pdf,.doc,.docx" placeholder="lampiran">
                        <span><small>*berbentuk pdf, doc, docx</small></span>
                        @error('lampiran')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis Izin</label>
                        <select class="form-select @error('jenis_izin') is-invalid @enderror" wire:model="jenis_izin">
                            <option value="">--jenis izin--</option>
                            <option value="sakit">sakit</option>
                            <option value="cuti">cuti</option>
                        </select>
                        @error('jenis_izin')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail3">alasan</label>
                        <input type="text" class="form-control" id="exampleInputEmail3" wire:model="alasan"
                            placeholder="alasan">
                        @error('alasan')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- <div class="form-group">
                        <label>status</label>
                        <select class="form-select @error('status') is-invalid @enderror" wire:model="status">
                            <option value="admin">Admin</option>
                            <option value="karyawan">Karyawan</option>
                        </select>
                        @error('status')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div> --}}
                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>