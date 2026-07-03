@extends('layouts.app')

@section('title', 'Dashboard | Azucartrack')

@section('content')
    <section class="dashboard-title">
        <div>
            <h1>Dashboard</h1>
            <p>Overview of Sugarcane Farm Operations</p>
        </div>
    </section>

    <section class="operation-stat-grid" aria-label="Dashboard statistics">
        <article class="operation-stat-card" aria-label="Blank summary container"></article>
        <article class="operation-stat-card" aria-label="Blank summary container"></article>
        <article class="operation-stat-card" aria-label="Blank summary container"></article>
    </section>

    <section class="dashboard-grid">
        <article class="dashboard-card schedule-card" aria-label="Blank dashboard container"></article>
        <article class="dashboard-card growth-card" aria-label="Blank dashboard container"></article>
        <article class="dashboard-card verification-card" aria-label="Blank dashboard container"></article>
        <article class="dashboard-card fertilizer-card" aria-label="Blank dashboard container"></article>
        <article class="dashboard-card activity-card" aria-label="Blank dashboard container"></article>
    </section>
@endsection
