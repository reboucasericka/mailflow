<?php

namespace App\Http\Controllers;

use App\Models\EmailList;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class EmailListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Retorna a view com a lista paginada de listas de emails
        $search = request()->search;

        $emailLists = EmailList::query() // consulta para a tabela emaillists

            ->withCount('subscribers') // carrega o contador de subscribers

            ->when($search, fn (Builder $query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhere('id', '=', $search))

            ->paginate(15)
            ->appends(compact('search'));

        return view('email-list.index', [
            'emailLists' => $emailLists,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retorna a view com o formulário de criação de uma nova lista
        return view('email-list.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Valida os campos enviados pelo formulário
        $request->validate([
            'title' => ['required', 'string', 'max:255'], // título obrigatório
            'file' => ['required', 'file', 'mimes:csv'],  // arquivo CSV obrigatório
        ]);

        // Extrai os emails do arquivo CSV enviado
        $emails = $this->getEmailsFromCsvFile($request->file('file'));

        // Cria a lista e seus subscribers dentro de uma transação
        DB::transaction(function () use ($request, $emails) {
            // Cria a lista de emails
            $emailList = EmailList::query()->create(['title' => $request->title]);

            // Cria vários subscribers associados à lista
            $emailList->subscribers()->createMany($emails);
        });

        // Redireciona de volta para a listagem
        return to_route('email-list.index');
    }

    private function getEmailsFromCsvFile(UploadedFile $file): array
    {
        // Abre o arquivo CSV para leitura
        $fileHandle = fopen($file->getRealPath(), 'r');

        $emails = [];

        // Lê cada linha do CSV
        while (($row = fgetcsv($fileHandle, null, ',')) !== false) {

            // Ignora a linha de cabeçalho
            if ($row[0] == 'Name' && $row[1] == 'Email') {
                continue;
            }

            // Adiciona cada item ao array final
            $items[] = [
                'name' => $row[0],   // primeira coluna: nome
                'email' => $row[1],  // segunda coluna: email
            ];
        }

        // Fecha o arquivo após leitura
        fclose($fileHandle);

        // Retorna o array com os dados extraídos
        return $items;
    }

    /**
     * Display the specified resource.
     */
    public function show(EmailList $emailList)
    {
        // Método reservado para exibir uma lista específica
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmailList $emailList)
    {
        // Método reservado para exibir o formulário de edição
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmailList $emailList)
    {
        // Método reservado para atualizar uma lista existente
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailList $emailList)
    {
        // Método reservado para excluir uma lista
    }
}
