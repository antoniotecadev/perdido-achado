@extends('layouts.master')
@section('content')
<div class="newsletter" style="margin-top: 150px">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="newsletter_text d-flex flex-column justify-content-center align-items-lg-center align-items-md-center text-center">
          <h4 class="mb-2">{{ $estado == 0 ? 'REGISTAR DOCUMENTO PERDIDO' : 'REGISTAR DOCUMENTO ACHADO' }}</h4>
        </div>
      </div>
    </div>
      <div class="row">
      <div class="col-lg-12">
        <form method="post" action="{{ route('store.perdido.achado', ['estado' => $estado]) }}" enctype="multipart/form-data">
            @csrf
            <div class="d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <select id="newsletter_email" name="type_document_id" class="ml-2 mt-2">
                @foreach($tipo_documento as $tipdoc)
                    <option value="{{ $tipdoc->id }}">{{ $tipdoc->nome }}</option>
                @endforeach
                </select>
                <input id="newsletter_email" class="ml-2 mt-2" type="text" name="local" value="{{ old('local') }}" placeholder="{{ $estado == 0 ? 'Onde o documento supostamente perdeu' : 'Onde achou o documento'}} *" data-error="Local inválido.">
            </div>
            <div class="mb-2 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input id="newsletter_email" class=" ml-2 mt-2" type="text" name="numero" value="{{ old('numero') }}" placeholder="Número do documento *" data-error="Número inválido.">
                <textarea id="newsletter_email" class="ml-2 mt-2" name="descricao" placeholder="Descrição do documento" data-error="Descrição inválida.">{{ old('descricao') }}</textarea>
            </div>
            <div class="mb-2 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <input class="ml-2 mt-2" type="file" name="imagem">
            </div>
            <div class="mb-5 d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-center justify-content-center">
                <button id="newsletter_submit" type="submit" class="newsletter_submit_btn ml-2 mt-2 trans_300" value="Submit">Registar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection