<x-layouts.base>
    <div>
        <h1>Halo Karyawan {{ auth()->user()->name }} </h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</x-layouts.base>