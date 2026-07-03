@extends('layouts.app')

@section('title', 'Create User | Azucartrack')

@section('content')
    <section class="page-heading">
        <div>
            <p>User Management</p>
            <h1>Create User</h1>
        </div>
    </section>

    <form class="admin-form" method="POST" action="{{ route('users.store') }}">
        @include('users._form', ['submitLabel' => 'Create User'])
    </form>
@endsection
