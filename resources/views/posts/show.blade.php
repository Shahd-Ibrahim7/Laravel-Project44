@extends('layouts.app')

@section('title') Show  @endsection

@section('content')
      <div class="card mb-4" style="width:70%; margin:auto;">
        <div class="card-header">
          Post Info
        </div>
        <div class="card-body">
          <h5 class="card-title">Title: {{ $post['title'] }}</h5>
          <p class="card-text">Description:  {{ $post['description'] }}</p>
        </div>
      </div>

      <div class="card" style="width:70%; margin:auto;">
        <div class="card-header">
          Post Creator Info
        </div>
        <div class="card-body">
          <h5 class="card-title">Name: {{ $post['posted_by'] }}</h5>
          <p class="card-text mb-1">Email: {{ $post['email'] }}</p>
          <p class="card-text">Created At: {{ $post['created_at'] }}</p>
        </div>
      </div>
@endsection