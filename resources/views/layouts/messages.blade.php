<?php use Illuminate\Support\Facades\Session; ?>
@if(isset($errors) && count($errors) > 0)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <ul class="list-unstyled mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            @endforeach
        </ul>
    </div>
@endif
@if(Session::get('success', false))
    <?php $data = Session::get('success'); ?>
    @if(is_array($data))
        @foreach($data as $msg)
            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                <i class="fa fa-check"></i>
                {{ $msg }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endforeach
    @else
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <i class="fa fa-check"></i>
            {{ $data }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
@endif