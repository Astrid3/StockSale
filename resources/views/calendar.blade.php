<!DOCTYPE html>
<html>
<head>
    <title>Calendrier</title>
    <link href="{{ asset('css/fullcalendar.min.css') }}" rel='stylesheet' />
</head>
<body>
    
    <div id='calendar'></div>

    <script src="{{ asset('app.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                plugins: [ 'dayGrid', 'timeGrid' ],
                events: '/events',
            });
            calendar.render();
        });
    </script>
</body>
</html>