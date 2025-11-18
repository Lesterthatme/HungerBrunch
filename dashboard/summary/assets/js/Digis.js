function clocks(){
    var monthNames = ["JANUARY","FEBRUARY", "MARCH", "APRIL", "MAY","JUNE","JULY", "AUGUST", "SEPTEMBER", "OCTOBER","NOVEMBER", "DECEMBER" ];
    var dayNames = ["SUNDAY", "MONDAY", "TUESDAY", "WEDNESDAY", "THURSDAY", "FRIDAY", "SATURDAY" ];

    var today = new Date();

    document.getElementById('Date').innerHTML = (dayNames[today.getDay()] + " " + today.getDate() + ' ' + monthNames[today.getMonth()] + ' ' +today.getFullYear());


    var h = today.getHours();
    var m = today.getMinutes();
    var s = today.getSeconds();
    var day = h<11 ? 'AM' : 'PM';

    if(h == 0){
        h = 12;
    }
    if(h > 12){
        h = h -12;
        day = "PM";
    }

    h= h<10? '0'+h: h;
    m= m<10? '0'+m: m;
    s= s<10? '0'+s: s;

    document.getElementById('hours').innerHTML = h;
    document.getElementById('min').innerHTML = m;
    document.getElementById('sec').innerHTML = s;
    document.getElementById('day').innerHTML = day;
} var inter = setInterval(clocks);
