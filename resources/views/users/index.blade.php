@extends('adminlte::page')

@section('title', 'Data Pengguna')

@section('content_header')
    <h1 class="m-0 text-dark">Data Pengguna</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Pengguna</strong></h2>
                    <a href="{{ route('pengguna.create') }}" class="btn btn-primary btn-md float-right"> Tambah Pengguna</a>
                </div>
                <div class="card-body">
                    <x-adminlte-datatable 
                        id="usersTable" 
                        :heads="['NO.', 'NAMA LENGKAP', 'EMAIL', 'LEVEL', 'AKSI']"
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
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->level }}</td>
                                <td>
                                    <form action="{{ route('pengguna.destroy', $user->id) }}" method="post" style="display: inline;">
                                        @method('DELETE')
                                        @csrf
                                        <a href="{{ route('pengguna.edit', $user->id) }}" class="btn btn-md btn-warning">EDIT</a>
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
