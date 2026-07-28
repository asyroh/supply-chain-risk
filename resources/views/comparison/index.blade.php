@extends('layouts.app')

@section('content')
<h2 class="mb-4">🌍 Country Comparison</h2>

<div class="row mb-4">
<div class="col-md-6">
<label class="form-label">Country A</label>
<select class="form-select" id="countryA">
<option value="">Select Country</option>
@foreach($countries as $country)
<option value="{{ $country->id }}">{{ $country->country_name }}</option>
@endforeach
</select>
</div>
<div class="col-md-6">
<label class="form-label">Country B</label>
<select class="form-select" id="countryB">
<option value="">Select Country</option>
@foreach($countries as $country)
<option value="{{ $country->id }}">{{ $country->country_name }}</option>
@endforeach
</select>
</div>
</div>

<table class="table table-hover align-middle">
<thead class="table-primary"><tr><th>Metric</th><th id="nameA">A</th><th id="nameB">B</th></tr></thead>
<tbody>
<tr><td>Temperature</td><td id="tempA">-</td><td id="tempB">-</td></tr>
<tr><td>Wind</td><td id="windA">-</td><td id="windB">-</td></tr>
<tr><td>Rainfall</td><td id="rainA">-</td><td id="rainB">-</td></tr>
<tr><td>Currency</td><td id="currencyA">-</td><td id="currencyB">-</td></tr>
<tr><td>GDP</td><td id="gdpA">-</td><td id="gdpB">-</td></tr>
<tr><td>Inflation</td><td id="inflationA">-</td><td id="inflationB">-</td></tr>
<tr><td>Exports</td><td id="exportA">-</td><td id="exportB">-</td></tr>
<tr><td>Imports</td><td id="importA">-</td><td id="importB">-</td></tr>
<tr><td>Risk Score</td><td id="riskA">-</td><td id="riskB">-</td></tr>
<tr><td>Risk Level</td><td id="levelA">-</td><td id="levelB">-</td></tr>
</tbody>
</table>

<div class="card">

<div class="card-body">

<div style="height:420px">

<canvas id="compareChart"></canvas>

</div>

</div>

</div>
@endsection

@push('scripts')
<script>
let compareChart=null,countryA={},countryB={};
function fill(p,d){
['country','temperature','wind','rainfall','currency','gdp','inflation','exports','imports','risk','risk_level'].forEach(()=>{});
document.getElementById('name'+p).innerText=d.country;
document.getElementById('temp'+p).innerText=d.temperature;
document.getElementById('wind'+p).innerText=d.wind;
document.getElementById('rain'+p).innerText=d.rainfall;
document.getElementById('currency'+p).innerText=d.currency;
document.getElementById('gdp'+p).innerText=Number(d.gdp).toLocaleString();
document.getElementById('inflation'+p).innerText=d.inflation;
document.getElementById('export'+p).innerText=Number(d.exports).toLocaleString();
document.getElementById('import'+p).innerText=Number(d.imports).toLocaleString();
document.getElementById('risk'+p).innerText=d.risk;
document.getElementById('level'+p).innerText=d.risk_level;
}
function draw(){

    if(!countryA.country || !countryB.country) return;

    if(compareChart){
        compareChart.destroy();
    }

    compareChart = new Chart(
        document.getElementById('compareChart'),
        {
            type:'bar',

            data:{

                labels:[
                    'Temperature',
                    'Wind',
                    'Rainfall',
                    'Inflation',
                    'Weather',
                    'Currency',
                    'News',
                    'Risk'
                ],

                datasets:[

                    {

                        label:countryA.country,

                        data:[
                            countryA.temperature,
                            countryA.wind,
                            countryA.rainfall,
                            countryA.inflation,
                            countryA.weather_score,
                            countryA.currency_score,
                            countryA.news_score,
                            countryA.risk
                        ],

                        backgroundColor:'#2563eb',

                        borderColor:'#1d4ed8',

                        borderWidth:1,

                        borderRadius:8,

                        barThickness:32

                    },

                    {

                        label:countryB.country,

                        data:[
                            countryB.temperature,
                            countryB.wind,
                            countryB.rainfall,
                            countryB.inflation,
                            countryB.weather_score,
                            countryB.currency_score,
                            countryB.news_score,
                            countryB.risk
                        ],

                        backgroundColor:'#ef4444',

                        borderColor:'#dc2626',

                        borderWidth:1,

                        borderRadius:8,

                        barThickness:32

                    }

                ]

            },

            options:{

                responsive:true,

                maintainAspectRatio:false,

                interaction:{
                    mode:'index',
                    intersect:false
                },

                plugins:{

                    legend:{

                        position:'top',

                        labels:{

                            usePointStyle:true,

                            padding:20

                        }

                    },

                    tooltip:{

                        backgroundColor:'#1e293b',

                        titleColor:'#fff',

                        bodyColor:'#fff',

                        padding:12

                    }

                },

                scales:{

                    x:{

                        grid:{
                            display:false
                        }

                    },

                    y:{

                        beginAtZero:true,

                        grid:{

                            color:'#e5e7eb'

                        }

                    }

                }

            }

        }

    );

}
function loadCountry(id,p){
fetch('/comparison/'+id).then(r=>r.json()).then(d=>{if(p==='A')countryA=d;else countryB=d;fill(p,d);draw();});
}
countryA.onchange=undefined;
document.getElementById('countryA').addEventListener('change',e=>loadCountry(e.target.value,'A'));
document.getElementById('countryB').addEventListener('change',e=>loadCountry(e.target.value,'B'));
</script>
@endpush
