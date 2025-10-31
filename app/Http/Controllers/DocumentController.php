<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Models\Document;
use App\Models\TypeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function registerPerdido(){
        return view('perdido_achado', ['tipo_documento' => $this->getTypeDocuments(), 'estado' => '0']);
    } 

    public function registerAchado(){
        return view('perdido_achado', ['tipo_documento' => $this->getTypeDocuments(), 'estado' => '1']);
    } 

    public function storePerdidoAchado(DocumentRequest $request, $estado)
    {   
        try{
            DB::beginTransaction();
            if(Auth::check()): 
                $document = new Document();
                $document->id_cliente = Auth::id();
                $document->estado = $estado;
                $document->fill($request->all());
                $document->nome_imagem = $this->uploadImage($request);
                $document->save();
                DB::commit();
                return redirect('/registerperdido')->with('success', 'Documento perdido: ' . $request->numero . ' registado com sucesso.');
            else:
                DB::rollBack();
                return redirect()->to('/login');
            endif;
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect('/registerperdido')->with('error', 'Documento perdido: ' . $request->numero . ' não registado. ' . $e->getMessage());
        }
    }

    public function getTypeDocuments()
    {
        return DB::table('tipo_documento')->get();
    }

    private function uploadImage($request)
    {
        if($request->hasFile('imagem')):
            $file = $request->file('imagem');
            // $filename = $file->getClientOriginalName();
            $filename = 'document-' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/', $filename);
            return $filename;
        else:
            DB::rollBack();
            return '';
        endif;
    }

    public function getAllRandomDocument($isHome, $estado)
    {
    if($isHome):
        return DB::table('documento as dc')
        ->join('tipo_documento as td', 'dc.type_document_id', '=', 'td.id')
        ->where('aprovacao', '1')
        ->select('dc.id','dc.type_document_id', 'dc.numero', 'dc.estado', 'dc.nome_imagem', 'dc.local', 'dc.descricao', 'td.nome')
        ->get();
    else:
        return DB::table('documento as dc')
        ->join('tipo_documento as td', 'dc.type_document_id', '=', 'td.id')
        ->where('aprovacao', '1')
        ->where('dc.estado', $estado)
        ->select('dc.id','dc.type_document_id', 'dc.numero', 'dc.estado', 'dc.nome_imagem', 'dc.local', 'dc.descricao', 'td.nome')
        ->get();
    endif;
    }
}
