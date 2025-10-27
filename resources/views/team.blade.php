@extends('layouts.base')
@section('title', 'Our Team')

@section('content')
<section class="section">
  <h2>Meet the Foodizo Team</h2>
  <p style="text-align:center; max-width: 800px; margin: 0 auto; font-size: 16px; color: #555;">
    At Foodizo, our team is dedicated to delivering happiness to every customer. We work behind the scenes to ensure smooth operations, innovative solutions, and excellent service.
  </p>

  <!-- Departments Grid -->
  <div class="grid" style="margin-top: 40px;">

    <!-- Engineering -->
    <div class="card">
      <h3>Engineering Team</h3>
      <p>Building the technology that powers our platform and enhances customer experience.</p>
    </div>

    <!-- Product -->
    <div class="card">
      <h3>Product Team</h3>
      <p>Designing and improving products that delight our customers every day.</p>
    </div>

    <!-- Marketing -->
    <div class="card">
      <h3>Marketing Team</h3>
      <p>Creating campaigns and strategies to connect Foodizo with food lovers everywhere.</p>
    </div>

    <!-- Operations -->
    <div class="card">
      <h3>Operations Team</h3>
      <p>Ensuring smooth delivery, efficient workflows, and excellent customer support.</p>
    </div>

    <!-- Design -->
    <div class="card">
      <h3>Design Team</h3>
      <p>Crafting engaging visuals and experiences that make Foodizo user-friendly and appealing.</p>
    </div>

  </div>

  <div style="text-align:center; margin-top:50px; font-size:16px; color:#555;">
    <p>Interested in joining our team? Explore opportunities on our <a href="careers" style="color:#f2bc4f;">careers page</a> and help us deliver happiness.</p>
  </div>
</section>

@endsection