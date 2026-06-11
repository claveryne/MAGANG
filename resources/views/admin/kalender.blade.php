@extends('admin.dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
    
    {{-- Tabs --}}
    <ul class="nav nav-tabs" id="statusTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link active" id="peminjaman-tab" data-bs-toggle="tab" data-bs-target="#peminjaman" type="button" role="tab">
                Peminjaman
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button style="color: #255188;" class="nav-link" id="pemeliharaan-tab" data-bs-toggle="tab" data-bs-target="#pemeliharaan" type="button" role="tab">
                Pemeliharaan
            </button>
        </li>
    </ul>
</div>

<div class="container-fluid mt-4">
    <div class="d-flex">
        <div class="flex-grow-1">
            <div class="tab-content" id="jenisTabsContent">
                {{-- Tab Peminjaman --}}
                <div class="tab-pane fade show active" id="peminjaman" role="tabpanel">
                    <div class="card shadow-sm p-3 rounded-4">
                        <div id="calendar-peminjaman"></div>
                    </div>
                </div>

                {{-- Tab Pemeliharaan --}}
                <div class="tab-pane fade" id="pemeliharaan" role="tabpanel">
                    <div class="card shadow-sm p-3 rounded-4">
                        <div id="calendar-pemeliharaan"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar-peminjaman');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height:600,
            locale: 'id',
            events: @json($events),
            eventClick: function(info) {
                alert(
                    'Peminjaman\n' +
                    'Aset: ' + info.event.title + '\n' +
                    'Tanggal: ' + info.event.start.toLocaleDateString('id-ID')
                );
            }
        });
        calendar.render();

        var calendarPemeliharaanEl = document.getElementById('calendar-pemeliharaan');
        var calendarPemeliharaan = new FullCalendar.Calendar(calendarPemeliharaanEl, {
            initialView: 'dayGridMonth',
            height:600,
            locale: 'id',
            events: @json($eventsPemeliharaan),
            eventClick: function(info) {
                alert(
                    'Pemeliharaan\n' +
                    'Aset: ' + info.event.title + '\n' +
                    'Tanggal: ' + info.event.start.toLocaleDateString('id-ID')
                );
            }
        });
        calendarPemeliharaan.render();

        document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function () {
                calendar.updateSize();
                calendarPemeliharaan.updateSize();
            });
        });
    });
</script>

@endsection