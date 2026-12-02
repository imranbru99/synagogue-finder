@extends('layouts.app')

@section('title', 'Shulnear')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Shulnear</h1>
        <p>Shulnear lists a synagogue, the nusach of the service, the city, and the Shabbat minyan time you last checked.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Shuls</a></div>
        <ul><li><strong>Shul</strong> — recorded on each shuls row.</li><li><strong>Nusach</strong> — recorded on each shuls row.</li><li><strong>City</strong> — recorded on each shuls row.</li><li><strong>Shabbat minyan</strong> — recorded on each shuls row.</li><li><strong>Checked</strong> — recorded on each shuls row.</li><li><strong>Visited</strong> — recorded on each shuls row.</li><li><strong>Note</strong> — recorded on each shuls row.</li></ul>
    </div>
</section>
@endsection
