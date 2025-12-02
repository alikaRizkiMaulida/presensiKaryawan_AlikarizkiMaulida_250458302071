<x-layouts.base>
    <div>
        <h1 class="mb-3">Selamat Datang, {{ auth()->user()->name }}</h1>
        <div class="d-flex justify-content-center">
            <div class="embed-map-fixed">
                <div class="embed-map-container"><iframe class="embed-map-frame" frameborder="0" scrolling="no"
                        marginheight="0" marginwidth="0"
                        src="https://maps.google.com/maps?width=500&height=250&hl=en&q=politeknik%20idn%20bogor&t=h&z=18&ie=UTF8&iwloc=B&output=embed"></iframe><a
                        href="https://sprunkiretake.net"
                        style="font-size:2px!important;color:gray!important;position:absolute;bottom:0;left:0;z-index:1;max-height:1px;overflow:hidden">sprunki
                        retake</a></div>
                <style>
                    .embed-map-fixed {
                        position: relative;
                        text-align: right;
                        width: 800px;
                        height: 300px;
                    }

                    .embed-map-container {
                        overflow: hidden;
                        background: none !important;
                        width: 800px;
                        height: 300px;
                    }

                    .embed-map-frame {
                        width: 800px !important;
                        height: 300px !important;
                    }
                </style>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Jenis Izin</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permission as $izin)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $izin->jenis_izin }}</td>
                        <td>{{ $izin->created_at->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge
                            @if ($izin->status == 'pending') bg-warning
                            @elseif($izin->status == 'disetujui') bg-success
                            @else bg-danger
                            @endif">
                                {{ ucfirst($izin->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Belum ada pengajuan izin.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>


        </div>
    </div>
</x-layouts.base>