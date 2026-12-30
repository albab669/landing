@extends('layouts.admin')

@section('admin_title', 'Pendaftaran Pelajar')

@section('admin_badge')
    <i class="bi bi-people text-gold"></i>
    <span>Modul Pendaftaran</span>
@endsection

@section('admin_heading', 'Pengurusan Pendaftaran Pelajar')

@section('admin_subheading', 'Semak permohonan baharu daripada borang landing page, kemas kini status susulan WhatsApp, dan pantau statistik semasa pusat pengajian.')

@section('admin_hero_right')
    <a href="{{ route('home') }}#pendaftaran" target="_blank" class="btn btn-gold btn-sm rounded-1 px-3 py-2">
        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Borang di Laman
    </a>
@endsection

@section('admin_content')
    <livewire:admin.dashboard />
@endsection
