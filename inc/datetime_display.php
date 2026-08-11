<?php
// Current system time (updates every second)
$serverTime = date('Y-m-d H:i:s');
?>
<span id="system-time" class="system-time" data-initial="<?php echo htmlspecialchars($serverTime); ?>"><?php echo htmlspecialchars($serverTime); ?></span>
<script>
(function(){
    function pad(n){ return (n<10?'0':'')+n; }
    function formatDate(d){
        return d.getFullYear()+'-'+pad(d.getMonth()+1)+'-'+pad(d.getDate())+' '+pad(d.getHours())+':'+pad(d.getMinutes())+':'+pad(d.getSeconds());
    }
    var el = document.getElementById('system-time');
    if(!el) return;
    function tick(){ el.textContent = formatDate(new Date()); }
    tick();
    setInterval(tick, 1000);
})();
</script>
