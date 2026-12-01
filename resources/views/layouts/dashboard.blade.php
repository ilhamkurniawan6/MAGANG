@extends('layouts.app')

{{-- Dipakai: @extends('layouts.dashboard', ['role' => 'admin', 'active' => 'dashboard', 'title' => 'Judul Topbar']) --}}
@section('title', ($title ?? 'Dashboard') . ' - KADIN Digital Hub')

@section('body_attrs')data-roles="{{ $role }}" data-active="{{ $active }}" data-title="{{ $title }}"@endsection

@section('body')
  <div class="dashboard-wrapper">
    <!-- Sidebar & topbar dirender oleh ui.initDashboard() sesuai peran pengguna -->
    <div id="sidebar-container"></div>

    <div class="dashboard-main">
      <div id="topbar-container"></div>

      <main class="dashboard-content">
        <div id="alert-container"></div>

@yield('content')

      </main>
    </div>
  </div>

@yield('modals')
@endsection
