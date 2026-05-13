@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">Brand</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <div>
                            <canvas id="myChart1"></canvas>
                        </div>                       
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">Type</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <div>
                            <canvas id="myChart2"></canvas>
                        </div>                       
                    </div>
                </div>
            </div>
        </div>   
        <div class="col-lg-4">             
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">Repair Status</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <div>
                            <canvas id="myChart3"></canvas>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>                    
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">WO Status</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <div>
                            <canvas id="myChart4"></canvas>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>                    
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">Payment Status</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <div>
                            <canvas id="myChart5"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>                    
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">Customer Name</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <div>
                            <canvas id="myChart6"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>                    

        
    </div>

<!-- Statistics Widget -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">New Stock Availability</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">
                        <div class="stats-list">
                            <div class="stats-info">
                                <p>{{$availabletool[11]->product}} <strong>{{$availabletool[11]->available}} <small>/ {{$availabletool[11]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{(((int)$availabletool[11]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>                            
                            <div class="stats-info">
                                <p>{{$availabletool[9]->product}} <strong>{{$availabletool[9]->available}} <small>/ {{$availabletool[9]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-dark" role="progressbar" style="width: {{(((int)$availabletool[9]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[10]->product}} <strong>{{$availabletool[10]->available}} <small>/ {{$availabletool[10]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{(((int)$availabletool[10]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[0]->product}} <strong>{{$availabletool[0]->available}} <small>/ {{$availabletool[0]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{(((int)$availabletool[0]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[1]->product}} <strong>{{$availabletool[1]->available}} <small>/ {{$availabletool[1]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{(((int)$availabletool[1]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[2]->product}} <strong>{{$availabletool[2]->available}} <small>/ {{$availabletool[2]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{(((int)$availabletool[2]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="62" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[3]->product}} <strong>{{$availabletool[3]->available}} <small>/ {{$availabletool[3]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-dark" role="progressbar" style="width: {{(((int)$availabletool[3]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[4]->product}} <strong>{{$availabletool[4]->available}} <small>/ {{$availabletool[4]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{(((int)$availabletool[4]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="62" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[5]->product}} <strong>{{$availabletool[5]->available}} <small>/ {{$availabletool[5]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{(((int)$availabletool[5]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[6]->product}} <strong>{{$availabletool[6]->available}} <small>/ {{$availabletool[6]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-secondary" role="progressbar" style="width: {{(((int)$availabletool[6]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[7]->product}} <strong>{{$availabletool[7]->available}} <small>/ {{$availabletool[7]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{(((int)$availabletool[7]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="stats-info">
                                <p>{{$availabletool[8]->product}} <strong>{{$availabletool[8]->available}} <small>/ {{$availabletool[8]->total}}</small></strong></p>
                                <div class="progress slidebar">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{(((int)$availabletool[8]->available/(int)$sumavailable)*100).'%'}}" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>            
        </div>
        

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between">
                        <h3 class="card-title">New Stock Tool Statistics Availability</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="position-relative mb-4">


                        <div class="statistics">
                            <div class="row">
                                <div class="col-md-6 col-6 text-center">
                                    <div class="stats-box mb-4" style="margin-bottom: 2rem !important;">
                                        <p style="margin-bottom: 0rem">Total Tools</p>
                                        <h3>{{$sumtotal}}</h3>
                                    </div>
                                </div>
                                <div class="col-md-6 col-6 text-center">
                                    <div class="stats-box mb-4" style="margin-bottom: 2rem !important;">
                                        <p style="margin-bottom: 0rem">Total Available</p>
                                        <h3>{{$sumavailable}}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="progress mb-4" style="margin-bottom: 2rem !important;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{round((((int)$availabletool[11]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[11]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-dark" role="progressbar" style="width: {{round((((int)$availabletool[9]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[9]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{round((((int)$availabletool[10]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[10]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-purple" role="progressbar" style="width: {{round((((int)$availabletool[0]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[0]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{round((((int)$availabletool[1]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="18" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[1]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{round((((int)$availabletool[2]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="12" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[2]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-dark" role="progressbar" style="width: {{round((((int)$availabletool[3]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="12" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[3]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{round((((int)$availabletool[4]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[4]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{round((((int)$availabletool[5]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[5]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: {{round((((int)$availabletool[6]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[6]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{round((((int)$availabletool[7]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[7]->available/(int)$sumavailable)*100)).'%'}}</div>
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{round((((int)$availabletool[8]->available/(int)$sumavailable)*100)).'%'}}" aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{round((((int)$availabletool[8]->available/(int)$sumavailable)*100)).'%'}}</div>
                        </div>
                        <div>
                            <p><i class="far fa-dot-circle text-info mr-2"></i>{{$availabletool[11]->product}} <span class="float-right">{{$availabletool[11]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-dark mr-2"></i>{{$availabletool[9]->product}} <span class="float-right">{{$availabletool[9]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-danger mr-2"></i>{{$availabletool[10]->product}} <span class="float-right">{{$availabletool[10]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-purple mr-2"></i>{{$availabletool[0]->product}} <span class="float-right">{{$availabletool[0]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-warning mr-2"></i>{{$availabletool[1]->product}} <span class="float-right">{{$availabletool[1]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-success mr-2"></i>{{$availabletool[2]->product}} <span class="float-right">{{$availabletool[2]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-dark mr-2"></i>{{$availabletool[3]->product}} <span class="float-right">{{$availabletool[3]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-danger mr-2"></i>{{$availabletool[4]->product}} <span class="float-right">{{$availabletool[4]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-info mr-2"></i>{{$availabletool[5]->product}} <span class="float-right">{{$availabletool[5]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-secondary mr-2"></i>{{$availabletool[6]->product}} <span class="float-right">{{$availabletool[6]->available}}</span></p>
                            <p><i class="far fa-dot-circle text-warning mr-2"></i>{{$availabletool[7]->product}} <span class="float-right">{{$availabletool[7]->available}}</span></p>
                            <p class="mb-0"><i class="far fa-dot-circle text-success mr-2"></i>{{$availabletool[8]->product}} <span class="float-right">{{$availabletool[8]->available}}</span></p>
                        </div>       
                    </div>
                </div>
            </div>
        </div>       
    </div>
    <!-- /Statistics Widget -->    
</div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <style>
        .stats-info {
            background-color: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 4px;
            margin-bottom: 20px;
            padding: 15px;
            text-align: center;
            margin-bottom: 5px;
        }

        .stats-info p {
            display: flex;
            font-size: 12px;
            justify-content: space-between;
            margin-bottom: 5px;
            margin-top: 0;
        }

        .progress {
            display: -ms-flexbox;
            display: flex;
            height: 1.5rem;
            overflow: hidden;
            font-size: .75rem;
            background-color: #e9ecef;
            border-radius: .25rem;
        }

        .slidebar {
            height: 7px;
        }

        .stats-box {
            background-color: #f9f9f9;
            border: 1px solid #e3e3e3;
            margin-bottom: 15px;
            padding: 5px;
        }
    </style>
@stop

@section('js')
    <script>
        console.log('Hi!');
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script type="text/javascript">	
        const data1 = {
            labels: [
                {!!$data_chart_brand["labels"]!!}
            ],
            datasets: [{
                label: 'My First Dataset',
                data: [{{$data_chart_brand["datanya"]}}],
                backgroundColor: [
                    'rgb(255, 0, 0)',
                    'rgb(40, 34, 191)',
                    'rgb(255, 205, 86)',
                    'rgb(0, 0, 0)',
                    'rgb(223, 3, 252)',
                    'rgb(34, 255, 0)',
                    'rgb(211, 220, 227)'
                ],
                hoverOffset: 4
            }]
        };

        const config1 = {
            type: 'pie',
            data: data1,
            options: {
                plugins: {
                legend: {
                    labels: {
                    generateLabels: (chart) => {
                        const datasets = chart.data.datasets;
                        return datasets[0].data.map((data, i) => ({
                        text: `${chart.data.labels[i]}: ${data}`,
                        fillStyle: datasets[0].backgroundColor[i],
                        }))
                    }
                    }
                }
                }
            }
        };

        
        const data2 = {
            labels: [
                {!!$data_chart_type["labels"]!!}
            ],
            datasets: [{
                label: 'My First Dataset',
                data: [{{$data_chart_type["datanya"]}}],
                backgroundColor: [
                    'rgb(255, 0, 0)',
                    'rgb(40, 34, 191)',
                    'rgb(255, 205, 86)',
                    'rgb(0, 0, 0)',
                    'rgb(223, 3, 252)',
                    'rgb(34, 255, 0)',
                    'rgb(211, 220, 227)'

                ],
                hoverOffset: 4
            }]
        };

        const config2 = {
            type: 'pie',
            data: data2,
            options: {
                plugins: {
                legend: {
                    labels: {
                    generateLabels: (chart) => {
                        const datasets = chart.data.datasets;
                        return datasets[0].data.map((data, i) => ({
                        text: `${chart.data.labels[i]}: ${data}`,
                        fillStyle: datasets[0].backgroundColor[i],
                        }))
                    }
                    }
                }
                }
            }
        };

        
        const data3 = {
            labels: [
                {!!$data_chart_repairstat["labels"]!!}
            ],
            datasets: [{
                label: 'My First Dataset',
                data: [{{$data_chart_repairstat["datanya"]}}],
                backgroundColor: [
                    'rgb(255, 0, 0)',
                    'rgb(40, 34, 191)',
                    'rgb(255, 205, 86)',
                    'rgb(0, 0, 0)',
                    'rgb(223, 3, 252)',
                    'rgb(34, 255, 0)',
                    'rgb(211, 220, 227)'

                ],
                hoverOffset: 4
            }]
        };

        const config3 = {
            type: 'pie',
            data: data3,
            options: {
                plugins: {
                legend: {
                    labels: {
                    generateLabels: (chart) => {
                        const datasets = chart.data.datasets;
                        return datasets[0].data.map((data, i) => ({
                        text: `${chart.data.labels[i]}: ${data}`,
                        fillStyle: datasets[0].backgroundColor[i],
                        }))
                    }
                    }
                }
                }
            }
        };

        
        const data4 = {
            labels: [
                {!!$data_chart_wostat["labels"]!!}
            ],
            datasets: [{
                label: 'My First Dataset',
                data: [{{$data_chart_wostat["datanya"]}}],
                backgroundColor: [
                    'rgb(255, 0, 0)',
                    'rgb(40, 34, 191)',
                    'rgb(255, 205, 86)',
                    'rgb(0, 0, 0)',
                    'rgb(223, 3, 252)',
                    'rgb(34, 255, 0)',
                    'rgb(211, 220, 227)'

                ],
                hoverOffset: 4
            }]
        };

        const config4 = {
            type: 'pie',
            data: data4,
            options: {
                plugins: {
                legend: {
                    labels: {
                    generateLabels: (chart) => {
                        const datasets = chart.data.datasets;
                        return datasets[0].data.map((data, i) => ({
                        text: `${chart.data.labels[i]}: ${data}`,
                        fillStyle: datasets[0].backgroundColor[i],
                        }))
                    }
                    }
                }
                }
            }
        };

        
        const data5 = {
            labels: [
                {!!$data_chart_paymentstatus["labels"]!!}
            ],
            datasets: [{
                label: 'My First Dataset',
                data: [{{$data_chart_paymentstatus["datanya"]}}],
                backgroundColor: [
                    'rgb(255, 0, 0)',
                    'rgb(40, 34, 191)',
                    'rgb(255, 205, 86)',
                    'rgb(0, 0, 0)',
                    'rgb(223, 3, 252)',
                    'rgb(34, 255, 0)',
                    'rgb(211, 220, 227)'

                ],
                hoverOffset: 4
            }]
        };

        const config5 = {
            type: 'pie',
            data: data5,
            options: {
                plugins: {
                legend: {
                    labels: {
                    generateLabels: (chart) => {
                        const datasets = chart.data.datasets;
                        return datasets[0].data.map((data, i) => ({
                        text: `${chart.data.labels[i]}: ${data}`,
                        fillStyle: datasets[0].backgroundColor[i],
                        }))
                    }
                    }
                }
                }
            }
        };

        
        const data6 = {
            labels: [
                {!!$data_chart_customername["labels"]!!}
            ],
            datasets: [{
                label: 'My First Dataset',
                data: [{{$data_chart_customername["datanya"]}}],
                backgroundColor: [
                    'rgb(255, 0, 0)',
                    'rgb(40, 34, 191)',
                    'rgb(255, 205, 86)',
                    'rgb(0, 0, 0)',
                    'rgb(223, 3, 252)',
                    'rgb(34, 255, 0)',
                    'rgb(211, 220, 227)'

                ],
                hoverOffset: 4
            }]
        };

        const config6 = {
            type: 'pie',
            data: data6,
            options: {
                plugins: {
                legend: {
                    labels: {
                    generateLabels: (chart) => {
                        const datasets = chart.data.datasets;
                        return datasets[0].data.map((data, i) => ({
                        text: `${chart.data.labels[i]}: ${data}`,
                        fillStyle: datasets[0].backgroundColor[i],
                        }))
                    }
                    }
                }
                }
            }
        };

        
        const myChart1 = new Chart(
        document.getElementById('myChart1'),
        config1,
        );
        const myChart2 = new Chart(
        document.getElementById('myChart2'),
        config2
        );
        const myChart3 = new Chart(
        document.getElementById('myChart3'),
        config3
        );
        const myChart4 = new Chart(
        document.getElementById('myChart4'),
        config4
        );
        const myChart5 = new Chart(
        document.getElementById('myChart5'),
        config5
        );
        const myChart6 = new Chart(
        document.getElementById('myChart6'),
        config6
        );
</script>
@stop
