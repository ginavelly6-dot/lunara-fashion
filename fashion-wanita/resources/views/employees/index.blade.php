@extends('layouts.app')

@section('title', 'Karyawan')
@section('breadcrumb', 'Karyawan')

@section('content')
    <div class="module-heading"><div><p class="eyebrow">STORE TEAM <span></span> PEOPLE</p><h1>Karyawan</h1><p class="page-subtitle">Kelola profil, peran operasional, dan status karyawan butik.</p></div></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <section class="catalog-summary" aria-label="Ringkasan karyawan">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-users"/></svg></span><div><small>Total karyawan</small><strong>{{ number_format($employeeCount) }} <i>orang</i></strong><span>Terdaftar di sistem</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-check"/></svg></span><div><small>Karyawan aktif</small><strong>{{ number_format($activeEmployeeCount) }} <i>aktif</i></strong><span>Bisa dipilih sebagai kasir</span></div></article>
    </section>

    <section class="supply-layout">
        <section class="panel supply-form-panel">
            <div class="panel-heading"><p class="panel-kicker">TEAM DIRECTORY</p><h2>Tambah karyawan</h2></div>
            <form class="stacked-form" method="POST" action="{{ route('employees.store') }}">
                @csrf
                <label class="form-field"><span>ID karyawan <b>*</b></span><input name="employee_number" value="{{ old('employee_number') }}" required maxlength="40" placeholder="EMP-004"></label>
                <label class="form-field"><span>Nama lengkap <b>*</b></span><input name="name" value="{{ old('name') }}" required maxlength="150"></label>
                <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" maxlength="150"></label>
                <label class="form-field"><span>Telepon</span><input name="phone" value="{{ old('phone') }}" maxlength="40"></label>
                <label class="form-field"><span>Peran <b>*</b></span><select name="role" required>@foreach ($roles as $role)<option value="{{ $role }}" @selected(old('role', 'Cashier') === $role)>{{ $role }}</option>@endforeach</select></label>
                <label class="form-field"><span>Alamat</span><textarea name="address" rows="2" maxlength="1200"></textarea></label>
                <input type="hidden" name="is_active" value="0">
                <label class="toggle-field"><span><strong>Status aktif</strong></span><input type="checkbox" name="is_active" value="1" checked></label>
                <button class="button button-primary" type="submit">Simpan karyawan</button>
            </form>
        </section>

        <section class="panel catalog-panel">
            <div class="catalog-toolbar">
                <div><p class="panel-kicker">TIM LUNARA</p><h2>Daftar karyawan <span class="result-count">{{ $employees->total() }}</span></h2></div>
                <form class="filter-form" method="GET" action="{{ route('employees.index') }}">
                    <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari nama / ID karyawan..." aria-label="Cari karyawan"></label>
                    <button class="button button-subtle" type="submit">Cari</button>
                </form>
            </div>
            <div class="table-wrap">
                <table class="data-table supply-table">
                    <thead><tr><th>KARYAWAN</th><th>ID</th><th>PERAN</th><th>TELEPON</th><th>TRANSAKSI</th><th>STATUS</th><th>AKSI</th></tr></thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr>
                                <td><strong class="table-main">{{ $employee->name }}</strong><small class="table-sub">{{ $employee->email ?: 'Email belum diisi' }}</small></td>
                                <td><code>{{ $employee->employee_number }}</code></td>
                                <td>{{ $employee->role }}</td>
                                <td>{{ $employee->phone ?: '—' }}</td>
                                <td>{{ number_format($employee->sales_count) }}</td>
                                <td><span class="status-pill {{ $employee->is_active ? 'status-active' : 'status-archived' }}">{{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <details class="supply-disclosure">
                                        <summary class="text-action">Edit</summary>
                                        <form class="supply-edit-form" method="POST" action="{{ route('employees.update', $employee) }}">
                                            @csrf @method('PUT')
                                            <label class="form-field"><span>ID karyawan</span><input name="employee_number" value="{{ $employee->employee_number }}" required maxlength="40"></label>
                                            <label class="form-field"><span>Nama</span><input name="name" value="{{ $employee->name }}" required maxlength="150"></label>
                                            <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ $employee->email }}" maxlength="150"></label>
                                            <label class="form-field"><span>Telepon</span><input name="phone" value="{{ $employee->phone }}" maxlength="40"></label>
                                            <label class="form-field"><span>Peran</span><select name="role">@foreach ($roles as $role)<option value="{{ $role }}" @selected($employee->role === $role)>{{ $role }}</option>@endforeach</select></label>
                                            <label class="form-field"><span>Alamat</span><textarea name="address" rows="2" maxlength="1200">{{ $employee->address }}</textarea></label>
                                            <input type="hidden" name="is_active" value="0">
                                            <label class="toggle-field"><span><strong>Karyawan aktif</strong></span><input type="checkbox" name="is_active" value="1" @checked($employee->is_active)></label>
                                            <button class="button button-primary button-small" type="submit">Simpan perubahan</button>
                                        </form>
                                    </details>
                                    <form class="inline-form" method="POST" action="{{ route('employees.destroy', $employee) }}" data-confirm="Hapus karyawan {{ $employee->name }}?">@csrf @method('DELETE')<button class="text-action text-danger" type="submit">Hapus</button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><div class="table-empty"><strong>Belum ada karyawan</strong><p>Tambahkan data karyawan butik.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-pagination"><span>Menampilkan {{ $employees->firstItem() ?? 0 }}–{{ $employees->lastItem() ?? 0 }} dari {{ $employees->total() }} karyawan</span>{{ $employees->links() }}</div>
        </section>
    </section>
@endsection
