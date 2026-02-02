@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded shadow">
        <p class="text-sm text-gray-500">Total Karyawan</p>
        <h2 class="text-2xl font-bold">120</h2>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-sm text-gray-500">Hadir Hari Ini</p>
        <h2 class="text-2xl font-bold">95</h2>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <p class="text-sm text-gray-500">Tidak Hadir</p>
        <h2 class="text-2xl font-bold">25</h2>
    </div>

</div>
@endsection
