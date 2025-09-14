@extends('layouts.master')

@section('title', 'Home')

@section('content')
    <h2>Selamat Datang</h2>
    <p>Ini mini project demo: layout master + Blade components.</p>

    <x-alert type="success">
        Data berhasil disimpan!
    </x-alert>

    <x-alert type="danger">
        Terjadi kesalahan saat memproses permintaan.
    </x-alert>

    <div style="margin-top:12px;">
        <x-button>Default Action</x-button>
        <x-button type="danger" style="margin-left:8px;">Hapus</x-button>
    </div>
@endsection
