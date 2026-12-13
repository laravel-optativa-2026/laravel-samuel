@extends('landing.layouts.layout')
@section('title', 'Empleados')

@section('header')
  <h1 class="text-3xl font-bold text-center my-6">
    Listado de empleados
  </h1>
@endsection

@section('content')
  <p class="mb-4">
      Total de empleados: {{ $employees->count() }}
  </p>
  @if($employees->isEmpty())
    <p>No hay empleados que cumplan el criterio.</p>
  @else
    <table class="w-full border-collapse text-center">
      <thead class="bg-slate-900 text-white">
        <tr>
          <th class="p-3">ID</th>
          <th class="p-3">Apellidos</th>
          <th class="p-3">Nombre</th>
          <th class="p-3">Edad</th>
          <th class="p-3">Fecha de contratación</th>
        </tr>
      </thead>

      <tbody>
        @foreach($employees as $employee)
          <tr class="border-b hover:bg-slate-200">
            <td class="p-3">{{ $employee->emp_id }}</td>
            <td>{{ $employee->emp_lastname }}</td>
            <td>{{ $employee->emp_firstname }}</td>
            <td>{{ \Carbon\Carbon::parse($employee->emp_birth_date)->age }}</td>
            <td>{{ $employee->emp_hire_date }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
@endsection