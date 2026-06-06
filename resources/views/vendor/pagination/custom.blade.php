@if ($paginator->hasPages())
<nav aria-label="Navigasi halaman">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:12px 0">

        {{-- Info halaman --}}
        <div style="font-size:12px;color:var(--v-muted)">
            Menampilkan
            <span style="color:var(--v-white);font-weight:600">{{ $paginator->firstItem() }}</span>
            –
            <span style="color:var(--v-white);font-weight:600">{{ $paginator->lastItem() }}</span>
            dari
            <span style="color:var(--v-white);font-weight:600">{{ $paginator->total() }}</span>
            data
        </div>

        {{-- Tombol navigasi --}}
        <div style="display:flex;align-items:center;gap:4px">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span style="
                    display:inline-flex;align-items:center;justify-content:center;
                    width:32px;height:32px;border-radius:8px;
                    background:rgba(255,255,255,.04);border:1px solid var(--v-border);
                    color:var(--v-muted);cursor:not-allowed;font-size:13px">
                    <i class="ti ti-chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" style="
                    display:inline-flex;align-items:center;justify-content:center;
                    width:32px;height:32px;border-radius:8px;
                    background:rgba(255,255,255,.04);border:1px solid var(--v-border);
                    color:var(--v-muted);text-decoration:none;font-size:13px;
                    transition:all .15s"
                    onmouseover="this.style.borderColor='rgba(201,168,76,.4)';this.style.color='var(--v-gold)'"
                    onmouseout="this.style.borderColor='var(--v-border)';this.style.color='var(--v-muted)'">
                    <i class="ti ti-chevron-left"></i>
                </a>
            @endif

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span style="
                        display:inline-flex;align-items:center;justify-content:center;
                        width:32px;height:32px;border-radius:8px;
                        color:var(--v-muted);font-size:12px">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span style="
                                display:inline-flex;align-items:center;justify-content:center;
                                width:32px;height:32px;border-radius:8px;
                                background:var(--v-gold);border:1px solid var(--v-gold);
                                color:#000;font-size:12px;font-weight:700;cursor:default">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" style="
                                display:inline-flex;align-items:center;justify-content:center;
                                width:32px;height:32px;border-radius:8px;
                                background:rgba(255,255,255,.04);border:1px solid var(--v-border);
                                color:var(--v-muted);text-decoration:none;font-size:12px;
                                transition:all .15s"
                                onmouseover="this.style.borderColor='rgba(201,168,76,.4)';this.style.color='var(--v-gold)'"
                                onmouseout="this.style.borderColor='var(--v-border)';this.style.color='var(--v-muted)'">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" style="
                    display:inline-flex;align-items:center;justify-content:center;
                    width:32px;height:32px;border-radius:8px;
                    background:rgba(255,255,255,.04);border:1px solid var(--v-border);
                    color:var(--v-muted);text-decoration:none;font-size:13px;
                    transition:all .15s"
                    onmouseover="this.style.borderColor='rgba(201,168,76,.4)';this.style.color='var(--v-gold)'"
                    onmouseout="this.style.borderColor='var(--v-border)';this.style.color='var(--v-muted)'">
                    <i class="ti ti-chevron-right"></i>
                </a>
            @else
                <span style="
                    display:inline-flex;align-items:center;justify-content:center;
                    width:32px;height:32px;border-radius:8px;
                    background:rgba(255,255,255,.04);border:1px solid var(--v-border);
                    color:var(--v-muted);cursor:not-allowed;font-size:13px">
                    <i class="ti ti-chevron-right"></i>
                </span>
            @endif

        </div>
    </div>
</nav>
@endif