@extends('layouts.base')
@section('title', 'Corporate')

@section('content')
 <section class="section">
  <h2>About Foodizo Corporate</h2>
  <p style="text-align:center; max-width: 800px; margin: 0 auto; font-size: 16px; color: #555;">
    Foodizo is committed to revolutionizing the food delivery industry through innovation, efficiency, and customer-centric solutions. We strive to build a platform that connects restaurants, riders, and customers seamlessly.
  </p>

  <!-- Mission & Vision -->
  <div class="grid" style="margin-top: 40px;">
    <div class="card">
      <img src="{{ asset("storage/mission.webp") }}" alt="Mission Image">
      <h3>Our Mission</h3>
      <p>To deliver happiness to every doorstep by providing fast, reliable, and convenient food delivery services.</p>
    </div>
    <div class="card">
      <img src="{{ asset("storage/vision.jpg") }}" alt="Vision Image">
      <h3>Our Vision</h3>
      <p>To be the most trusted and innovative food delivery platform globally, connecting people with the food they love.</p>
    </div>
  </div>

  <!-- Values Section -->
  <section style="margin-top: 50px;">
    <h2>Our Core Values</h2>
    <div class="grid" style="margin-top: 20px;">
      <div class="card">
        <h3>Innovation</h3>
        <p>Constantly improving our platform and services through cutting-edge technology.</p>
      </div>
      <div class="card">
        <h3>Customer Focus</h3>
        <p>Prioritizing customer satisfaction and ensuring every delivery exceeds expectations.</p>
      </div>
      <div class="card">
        <h3>Integrity</h3>
        <p>Conducting business ethically, transparently, and responsibly at all times.</p>
      </div>
      <div class="card">
        <h3>Collaboration</h3>
        <p>Working together across teams to deliver better solutions for our partners and customers.</p>
      </div>
    </div>
  </section>

  <!-- Business Overview -->
  <section style="margin-top: 50px;">
    <h2>Corporate Overview</h2>
    <div style="max-width: 900px; margin: 0 auto; text-align: center; color: #555; font-size: 16px;">
      <p>Founded with a vision to redefine the food delivery experience, Foodizo operates across multiple cities, partnering with hundreds of restaurants and thousands of delivery partners. Our corporate structure focuses on innovation, operational excellence, and strategic growth, enabling us to scale sustainably while delivering value to all stakeholders.</p>
    </div>
  </section>

  <div style="text-align:center; margin-top:50px; font-size:16px; color:#555;">
    <p>For corporate inquiries, partnerships, or business opportunities, contact us at <a href="mailto:corporate@foodizo.com" style="color:#f2bc4f;">corporate@foodizo.com</a>.</p>
  </div>
</section>

@endsection