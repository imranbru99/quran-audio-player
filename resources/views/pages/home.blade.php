@extends('layouts.app')

@section('title', 'Tilawahplay')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Tilawahplay</h1>
        <p>Tilawahplay queues a reciter and a surah, names the riwayah, and stores the minute where you paused. It keeps the log, not the audio file.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Audio</a></div>
        <ul><li><strong>Reciter</strong> — recorded on each audio row.</li><li><strong>Surah</strong> — recorded on each audio row.</li><li><strong>Riwayah</strong> — recorded on each audio row.</li><li><strong>Heard</strong> — recorded on each audio row.</li><li><strong>Paused minute</strong> — recorded on each audio row.</li><li><strong>Finished</strong> — recorded on each audio row.</li><li><strong>Remark</strong> — recorded on each audio row.</li></ul>
    </div>
</section>
@endsection
