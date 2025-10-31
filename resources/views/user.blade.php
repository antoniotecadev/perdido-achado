@extends('layouts.master')
@section('content')
<div class="newsletter" style="margin-top: 150px">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="newsletter_text d-flex flex-column justify-content-center align-items-lg-center align-items-md-center text-center">
          <h4 class="mb-0">{{ $user->nome }}</h4>
        </div>
      </div>
    </div>
      <div class="row">
      <div class="col-lg-12">
        <form method="post" action="{{ route('alter1.user') }}">
            @csrf
            <div class="mb-4 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="ml-2 mt-2" type="text" name="nome" value="{{ $user->nome }}" placeholder="Nome completo*" data-error="Nome inválido.">
                <input id="newsletter_email" class="ml-2 mt-2" type="tel" name="telefone" value="{{ $user->telefone }}" placeholder="Telefone*" data-error="Telefone inválido.">
                <input id="newsletter_email" class="ml-2 mt-2" type="email" name="email" value="{{ $user->email }}" placeholder="Email*" data-error="Email inválido.">
                <button id="newsletter_submit" type="submit" class="newsletter_submit_btn trans_300 ml-2 mt-2" value="Submit">Alterar</button>
            </div>
        </form>
        <form method="post" action="{{ route('alter2.user') }}">
            @csrf
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="ml-2 mt-2" type="text" name="facebook" value="{{ old('facebook') }}" placeholder="Link do facebook *">
            </div>
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <select id="newsletter_email" name="provincia" class="ml-2 mt-2">
                    @foreach($provincias as $pv)
                        <option value="{{ $pv->nome }}">{{ $pv->nome }}</option>
                    @endforeach
                </select>    
            </div>
            <div class="mb-4 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <button id="newsletter_submit" type="submit" class="newsletter_submit_btn trans_300 ml-2 mt-2" value="Submit">Alterar</button>
            </div>
        </form>
        <form method="post" action="{{ route('alter3.user') }}">
            @csrf
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="ml-2 mt-2" type="password" name="password" value="{{ old('password') }}" placeholder="Palavra passe *">
            </div>
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="ml-2 mt-2" type="password" name="password_confirmation" value="{{ old('password_confirmation') }}" placeholder="Confirmar palavra - passe *">
            </div>
            <div class="mb-4 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <button id="newsletter_submit" type="submit" class="newsletter_submit_btn trans_300 ml-2 mt-2" value="Submit">Alterar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection