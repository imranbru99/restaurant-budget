@extends('layouts.app')
@section('title', 'Restaurant Budget')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Cedardesk\'s Restaurant Budget is the restaurant record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Budget</h3><p>Budget name, Period, Planned, Budget note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Budget</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedardesk</h3><p>Money record, Due, Tax, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Hourly rate, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Budget</h3><p>Supplier, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedardesk</h3><p>Entry, Location, Closed, Witness</p></div></a></div>
</div></section>
@endsection
