@extends('layouts.master')
@section('content')
<div class="newsletter" style="margin-top: 150px">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="newsletter_text d-flex flex-column justify-content-center align-items-lg-center align-items-md-center text-center">
          <h4 class="mb-2">ENTRE EM SUA CONTA E ANUNCIE O QUE PERDEU OU O QUE ACHOU</h4>
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <form method="post" action="{{ route('login.perform') }}">
                @csrf
                <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                    <input id="newsletter_email" class="mt-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email*" data-error="Email inválido.">
                </div>
                @if($errors->has('email'))
                    <span class="text-danger mt-1 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">{{ $errors->first('email') }}</span>
                @endif
                <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                    <input id="newsletter_email" class="mt-2" type="password" name="password" value="{{ old('password') }}" placeholder="Palavra - passe*" data-error="Nome inválido.">
                </div>
                @if($errors->has('password'))
                    <span class="text-danger mt-1 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">{{ $errors->first('password') }}</span>
                @endif
                <div class="newsletter_form d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                    <button id="newsletter_submit" type="submit" class="newsletter_submit_btn trans_300" value="Submit">Entrar</button>
                </div>
            </form>
        </div>
    </div>
  </div>
</div>
@endsection