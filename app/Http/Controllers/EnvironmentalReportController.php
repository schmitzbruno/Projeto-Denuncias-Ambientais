<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnvironmentalReportController extends Controller
{
    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:35',
            'phone' => 'required|string|max:11',
            'cidade_category' => 'required|string',
            'address' => 'required|string|max:80',
            'crime_category' => 'required|string',
            'description' => 'required|string|max:2000',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'attachments.*' => 'nullable|file|max:5120',
        ]);

        $this->enviarEmail($request);
        return redirect()->back()->with('success', 'Denúncia enviada com sucesso para a Brigada Militar!');
    }

    private function enviarEmail($request)
    {
        // DEBUG - Para verificar se os anexos estão chegando
        Log::info('=== DEBUG ANEXOS ===');
        Log::info('Tem arquivos?', ['hasFile' => $request->hasFile('attachments')]);

        if ($request->hasFile('attachments')) {
            $files = $request->file('attachments');
            Log::info('Quantidade de arquivos:', ['count' => count($files)]);

            foreach ($files as $index => $file) {
                Log::info("Arquivo $index:", [
                    'nome' => $file->getClientOriginalName(),
                    'tamanho' => $file->getSize(),
                    'tipo' => $file->getMimeType(),
                    'path' => $file->getRealPath()
                ]);
            }
        }

        // Dados para o template
        $dados = [
            'nome' => $request->name,
            'telefone' => $request->phone,
            'cidade' => ucfirst($request->cidade_category),
            'endereco' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'tipo_crime' => ucfirst($request->crime_category),
            'descricao' => $request->description,
            'data_hora' => now()->format('d/m/Y H:i:s')
        ];

        Mail::send('emails.denuncia_ambiental', $dados, function ($message) use ($request) {
            $message->to('schmitzbruno1992@gmail.com')
                    ->subject('🚨 Nova Denúncia Ambiental - Patram Torres')
                    ->from('schmitzbruno1992@gmail.com', '3° Pelotão Ambiental');

            // Anexar arquivos se existirem
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    Log::info('Tentando anexar:', ['arquivo' => $file->getClientOriginalName()]);

                    $message->attach($file->getRealPath(), [
                        'as' => $file->getClientOriginalName(),
                        'mime' => $file->getMimeType()
                    ]);

                    Log::info('Arquivo anexado com sucesso:', ['arquivo' => $file->getClientOriginalName()]);
                }
            }
        });

        Log::info('E-mail enviado com sucesso');
    }
}
