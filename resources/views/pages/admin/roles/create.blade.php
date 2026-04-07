@extends('layouts.admin')

@section('content')
    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form method="POST" action="{{ route('admin.roles.store') }}">
            @csrf
            @include('pages.admin.roles._form')
        </form>
    </div>
@endsection
