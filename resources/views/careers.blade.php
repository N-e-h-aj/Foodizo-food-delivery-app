@extends('layouts.base')
@section('title', 'Career Page')

@section('content')
   <section class="section">
  <h2>Join the Foodizo Team</h2>
  <p style="text-align:center; max-width: 800px; margin: 0 auto; font-size: 16px; color: #555;">
    At Foodizo, we are passionate about delivering happiness to every customer. Our team thrives on creativity, collaboration, and innovation. 
    We are always looking for talented individuals to join our family and help shape the future of food delivery.
  </p>

  <h2 style="margin-top: 40px;">Open Positions</h2>
  <div class="grid">
    <div class="card">
     <h3>Software Engineer</h3>
      <p>Work on cutting-edge technology to improve our delivery platform.</p>
      <span class="status-badge confirmed">Full-time</span>
      <p>Apply via email: <a href="mailto:careers@foodizo.com">careers@foodizo.com</a></p>
    </div>

    <div class="card">
      <h3>Product Manager</h3>
      <p>Lead product initiatives and ensure features delight our customers.</p>
      <span class="status-badge confirmed">Full-time</span>
      <p>Apply via email: <a href="mailto:careers@foodizo.com">careers@foodizo.com</a></p>
    </div>

    <div class="card">
      <h3>Marketing Specialist</h3>
      <p>Design campaigns that connect Foodizo with food lovers everywhere.</p>
      <span class="status-badge confirmed">Contract</span>
      <p>Apply via email: <a href="mailto:careers@foodizo.com">careers@foodizo.com</a></p>
    </div>

    <div class="card">
       <h3>Customer Support Executive</h3>
      <p>Help our customers and ensure smooth delivery experiences.</p>
      <span class="status-badge confirmed">Part-time</span>
      <p>Apply via email: <a href="mailto:careers@foodizo.com">careers@foodizo.com</a></p>
    </div>
  </div>

  <div style="text-align: center; margin-top: 50px; font-size: 16px; color: #555;">
    <p>Interested in joining Foodizo but don’t see a role that fits? Send your CV to <a href="mailto:careers@foodizo.com">careers@foodizo.com</a> and we’ll keep it on file for future opportunities.</p>
  </div>
</section>

@endsection