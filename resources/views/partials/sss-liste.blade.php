<div class="sss">
    @foreach ($sorular as $q)
        <details class="sss-oge" data-belir>
            <summary><span>{{ $q['s'] }}</span><i aria-hidden="true"></i></summary>
            <div class="sss-cevap"><p>{{ $q['c'] }}</p></div>
        </details>
    @endforeach
</div>
