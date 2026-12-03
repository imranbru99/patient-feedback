@extends('layouts.app')
@section('title', 'Umberyard')
@section('meta_description', 'Patient Feedback is the operating desk Umberyard uses in Stockholm for healthcare work: customers, stock, money, and the people on the clinic.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Stockholm · Healthcare</p>
<h1>Patient Feedback</h1>
<p>Patient Feedback is the operating desk Umberyard uses in Stockholm for healthcare work: customers, stock, money, and the people on the clinic.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Umberyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Umberyard keeps</h2>
<p class="lede">These six books are the operating record for Patient Feedback. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Patient Feedback</h3><p>Chart number, Clinician, Follow up, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Patient Feedback</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umberyard</h3><p>Reference, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Emergency contact, Language, Shift, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Patient Feedback</h3><p>Supplier SKU, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umberyard</h3><p>Location, Closed, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Umberyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@patient-feedback.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@patient-feedback.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
