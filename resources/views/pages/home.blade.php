@extends('layouts.app')
@section('title', 'Silverpost')
@section('meta_description', 'In Paris, Silverpost runs Weekly Farm Review as the daily book of the farm, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Agriculture</p>
<h1>Weekly Farm Review</h1>
<p>In Paris, Silverpost runs Weekly Farm Review as the daily book of the farm, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverpost keeps</h2>
<p class="lede">These six books are the operating record for Weekly Farm Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Farm Review</h3><p>Field, Crop or herd, Irrigated, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Farm Review</h3><p>Account, Contact, Account note, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverpost</h3><p>Money record, Issued, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Farm Review</h3><p>Supplier, Supplier SKU, Last cost, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverpost</h3><p>Entry, Time, Follow up, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-farm-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-farm-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
