<div class="card shadow mb-4">

    <div class="card-header bg-success text-white">

        🌍 Global Supply Chain Risk Map

    </div>

    <div class="card-body p-0">

        <div id="worldMap" style="height:500px;"></div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded",function(){

    const map=L.map('worldMap').setView([20,0],2);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap'
        }
    ).addTo(map);

});

</script>