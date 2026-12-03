@extends('layouts.app')
@section('title', 'Patient Feedback')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Patient Feedback is the operating desk Umberyard uses in Stockholm for healthcare work: customers, stock, money, and the people on the clinic.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Patient Feedback</h3><p>Chart number, Clinician, Follow up, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Patient Feedback</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umberyard</h3><p>Reference, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Emergency contact, Language, Shift, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Patient Feedback</h3><p>Supplier SKU, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umberyard</h3><p>Location, Closed, File reference, Minutes</p></div></a></div>
</div></section>
@endsection
