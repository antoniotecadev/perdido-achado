@extends('layouts.master')
@section('content')
<div class="newsletter" style="margin-top: 150px">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="newsletter_text d-flex flex-column justify-content-center align-items-lg-center align-items-md-center text-center">
          <h4 class="mb-2">Regista - se</h4>
          <p>Ao se registar estará criando uma conta no sistema e poderá registar documentos perdidos e achados por você.</p>
        </div>
      </div>
    </div>
      <div class="row">
      <div class="col-lg-12">
        <form method="post" action="{{ route('register.perform') }}">
            @csrf
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="mt-2" type="text" name="nome" value="{{ old('nome') }}" placeholder="Nome completo*" data-error="Nome inválido.">
            </div>
            @if($errors->has('nome'))
                <span class="text-danger mt-1 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">{{ $errors->first('nome') }}</span>
            @endif
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="mt-2" type="tel" name="telefone" value="{{ old('telefone') }}" placeholder="Telefone*" data-error="Telefone inválido.">
            </div>
            @if($errors->has('telefone'))
                <span class="text-danger mt-1 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">{{ $errors->first('telefone') }}</span>
            @endif
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="mt-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email*" data-error="Email inválido.">
            </div>
            @if($errors->has('email'))
                <span class="text-danger mt-1 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">{{ $errors->first('email') }}</span>
            @endif
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="mt-2" type="password" name="password" value="{{ old('password') }}" placeholder="Palavra - passe *" data-error="Nome inválido.">
            </div>
            @if($errors->has('password'))
                <span class="text-danger mt-1 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">{{ $errors->first('password') }}</span>
            @endif
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="mt-2" type="password" name="password_confirmation" value="{{ old('password_confirmation') }}" placeholder="Confirmar palavra - passe *" data-error="Nome inválido.">
            </div>
            @if($errors->has('password_confirmation'))
                <span class="text-danger mt-1 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">{{ $errors->first('password_confirmation') }}</span>
            @endif
            <select name="tipo" hidden>
              <option default value="0">0</option>
            </select>
            <!-- <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class="mr-5 mt-2" type="url" placeholder="Link facebook" data-error="Link inválido">
                <select id="newsletter_email" class="mr-5 mt-2">
                    <option value="Luanda">Luanda</option>
                    <option value="Benguela">Benguela</option>
                </select>
            </div> -->
            <div class="newsletter_form d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <button id="newsletter_submit" type="submit" class="newsletter_submit_btn trans_300" value="Submit">Registar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection