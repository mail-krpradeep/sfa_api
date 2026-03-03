<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Astro IO - API Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body{
            background: #0c0b0b0f;
            font-family: 'Rubik';
            font-size:12px;
        }
        .accordion-item{
            border-color: #eaebe6;
        }
        .accordion-button:focus,
        .form-control:focus,
        .btn:focus,
        .btn:active {
            box-shadow:none;
        }
        .form-control{
            border-radius:50px;
        }
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        ::-webkit-scrollbar-track {
            background: #b0d8f7;
        }
        ::-webkit-scrollbar-thumb {
            background: #ebf0f3;
        }
        .badge.bg-secondary{
            background: #fff !important;
            border: 1px solid lightgray;
        }
        .btn-check:active+.btn-outline-dark:focus, .btn-check:checked+.btn-outline-dark:focus, .btn-outline-dark.active:focus, .btn-outline-dark.dropdown-toggle.show:focus, .btn-outline-dark:active:focus{
            box-shadow:none !important;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        function copyToClipboard(element) {
            alert(element);
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val($(element).text()).select();
            document.execCommand("copy");
            $temp.remove();
        }
    </script>
</head>
<?php
$collection = \DB::table('api_logs');

if( $val = request('api') ) $collection = $collection->where('url', 'like', '%'.$val.'%');

if ($val = request('req')) {
    $collection = $collection->where('req', 'like', '%'.$val.'%');
}

if ($val = request('call_type')) {
    if ($val == 'web') {
        $collection = $collection->where('call_app', 'web');
    } else {
        $collection = $collection->where(function($q) {
            $q->orWhere(function($q1){
                $q1->whereNotIn('call_app', ['web']);
            });
            $q->orWhere(function($q2){
                $q2->where('call_app');
            });
        });
    }
}

$collection = $collection->where('url', '!=', '%bookingupdate%');

$collection = $collection->orderBy('id', 'desc')->paginate(50);

if ( request('clear') ) {
    \DB::table('api_logs')->delete();
}
?>
<body>
<div class="container py-5">

    <div class="row mb-3">
        <div class="col-5 d-flex">
            <h5 class="mb-0"><b>Astro IO - API Logs</b></h5>
        </div>
        <div class="col-7">
            <form action="" method="get" id="searchForm">
                <div class="row">
                    <div class="col-12 text-end">

                        <input type="text" name="api" class="form-control me-2" value="{{ request('api') }}" placeholder="Search..." style="width:200px; display:inline-block;" />

                        <button type="submit" class="btn btn-dark d-inline-flex">
                            <i class="material-icons-outlined">search</i>
                        </button>

                        <a href="logs" class="btn btn-outline-dark d-inline-flex">
                            <i class="material-icons-outlined">refresh</i>
                        </a>

                        <a href="logs?clear=true" class="btn btn-outline-danger d-inline-flex">
                            <i class="material-icons-outlined">delete_sweep</i>
                        </a>

                    </div>
                </div>
            </form>
        </div>
    </div>


    @foreach( $collection as $model )
        <div class="accordion mb-2" id="One{{ $model->id }}">
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#Child{{ $model->id }}">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div class="d-flex align-items-center">

                                <span class="text-dark" style="font-weight:400; user-select:all;">
                                    {{ $model->url }}
                                </span>
                            </div>
                            <div>
                                <small class="me-4 text-secondary">{{ date('d-m-Y h:i A', strtotime($model->created_at)) }}</small>
                            </div>
                        </div>
                    </button>
                </h3>
                <div id="Child{{ $model->id }}" class="accordion-collapse collapse" data-bs-parent="#One{{ $model->id }}">
                    <div class="accordion-body">
                        <h6>Request JSON</h6>
                        <pre>
                            <?php
                            try {
                                echo json_encode(json_decode(json_encode(unserialize($model->req))), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                            } catch (\Exception $e) {}
                            ?>
                        </pre>
                        <hr>
                        <h6>
                            Response JSON
                            <button class="btn btn-sm btn-primary" onclick="copyToClipboard('#res-{{$model->id}}')">Copy</button>
                        </h6>
                        <br>
                        <pre style="max-height:300px" id="res-{{$model->id}}">
                            <?php
                            try {
                                $res = unserialize($model->res);
                                $res = json_encode($res);
                                echo json_encode(json_decode($res), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                            } catch (\Exception $e) {}
                            ?>
                        </pre>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-end">
        {!! $collection->appends(request()->all())->links('pagination::bootstrap-4') !!}
    </div>


</div>
</body>

<script>
    $(".submit-form").click(function(){
        if($(this).attr('for') == 'all'){
            $('#call_type').val('');
        }else{
            $('#call_type').val($(this).attr('for'));
        }
        $("#searchForm").submit();
    });
</script>
</html>
