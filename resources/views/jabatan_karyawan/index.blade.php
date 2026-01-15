@extends('adminlte::page')

@section('title', 'Data Jabatan Karyawan')

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan Karyawan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan Karyawan</strong></h2>
                    <a href="{{ route('jabatan-karyawan.create') }}" class="btn btn-primary btn-md float-right"> Tambah Jabatan Karyawan</a>
                </div>
                <div class="card-body">
                    <x-adminlte-datatable 
                        id="jabatanKaryawanTable" 
                        :heads="['NO.', 'NAMA JABATAN', 'NAMA KARYAWAN', 'TANGGAL MULAI', 'AKSI']"
                        :config="[
                            'pageLength' => 10,
                            'language' => [
                                'url' => '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json'
                            ],
                            'order' => [[0, 'asc']],
                            'columnDefs' => [
                                ['orderable' => false, 'targets' => [4]],
                                ['className' => 'text-center', 'targets' => [4]]
                            ]
                        ]"
                        bordered
                        striped
                        hoverable
                        with-buttons>
                        @php
                            $no = 1;
                        @endphp
                        @foreach ($jabatanKaryawan as $jk)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $jk->jabatan->nama_jabatan ?? '-' }}</td>
                                <td>{{ $jk->karyawan->nama_lengkap ?? '-' }}</td>
                                <td>{{ date('d-m-Y', strtotime($jk->tanggal_mulai)) }}</td>
                                <td>
                                    <form action="{{ route('jabatan-karyawan.destroy', $jk->id) }}" method="post" style="display: inline;">
                                        @method('DELETE')
                                        @csrf
                                        <a href="{{ route('jabatan-karyawan.edit', $jk->id) }}" class="btn btn-md btn-warning">EDIT</a>
                                        <button type="submit" class="btn btn-md btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">HAPUS</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </x-adminlte-datatable>
                </div>
            </div>
        </div>
    </div>
@stop
