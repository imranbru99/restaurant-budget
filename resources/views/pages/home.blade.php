@extends('layouts.app')
@section('title', 'Cedardesk')
@section('meta_description', 'Cedardesk\'s Restaurant Budget is the restaurant record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Restaurant</p>
<h1>Restaurant Budget</h1>
<p>Cedardesk\'s Restaurant Budget is the restaurant record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedardesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedardesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Budget</h3><p>Budget name, Period, Planned, Budget note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Budget</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedardesk</h3><p>Money record, Due, Tax, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Hourly rate, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Budget</h3><p>Supplier, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedardesk</h3><p>Entry, Location, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedardesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
