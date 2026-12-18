<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Carro;
use App\Models\Funcionario;
use App\Models\Pessoa;
use App\Models\Oficina;
use App\Models\OrdemServico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $pesquisa = trim((string) $request->query('pesquisa', ''));

        $clientes = Cliente::with('pessoa')
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where(function ($query) use ($pesquisa) {
                    $query->where('cpf', 'LIKE', "%{$pesquisa}%")
                        ->orWhere('email', 'LIKE', "%{$pesquisa}%")
                        ->orWhereHas('pessoa', function ($query) use ($pesquisa) {
                            $query->where('nome', 'LIKE', "%{$pesquisa}%");
                        });
                });
            })
            ->get();

        return view('clientes.index', compact('clientes'));
    }

    public function cliente($id)
    {
        $cliente = Cliente::findOrFail(($id));
        $carros = Carro::where('cliente_id', $id)->get();
        return view('clientes.cliente', compact('cliente', 'carros'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:255'],
            'cpf' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        DB::transaction(function () use ($validated): void {
            $pessoa = Pessoa::create([
                'nome' => $validated['nome'],
                'telefone' => $validated['telefone'],
            ]);

            Cliente::create([
                'pessoa_id' => $pessoa->id,
                'cpf' => $validated['cpf'],
                'email' => $validated['email'],
            ]);
        });

        return redirect()->route('clientes.index')->with('success', 'Cliente cadastrado com sucesso.');
    }

    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);

        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:255'],
            'cpf' => ['required', 'string', 'max:255', Rule::unique('clientes', 'cpf')->ignore($cliente->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('clientes', 'email')->ignore($cliente->id)],
        ]);

        DB::transaction(function () use ($cliente, $validated): void {
            $pessoa = $cliente->pessoa;

            if ($pessoa) {
                $pessoa->update([
                    'nome' => $validated['nome'],
                    'telefone' => $validated['telefone'],
                ]);
            } else {
                $pessoa = Pessoa::create([
                    'nome' => $validated['nome'],
                    'telefone' => $validated['telefone'],
                ]);
            }

            $cliente->update([
                'pessoa_id' => $pessoa->id,
                'cpf' => $validated['cpf'],
                'email' => $validated['email'],
            ]);
        });

        return redirect()->route('clientes.index')->with('success', 'Cliente atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente removido com sucesso');
    }

    //------------------serviços------------------

    public function indexServicos(Request $request)
    {
        $pesquisa = trim((string) $request->query('pesquisa', ''));

        $servicos = OrdemServico::with('carro')
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where(function ($query) use ($pesquisa) {
                    $query->where('numero', 'LIKE', "%{$pesquisa}%")
                        ->orWhereHas('carro', function ($query) use ($pesquisa) {
                            $query->where('placa', 'LIKE', "%{$pesquisa}%")
                                ->orWhere('modelo', 'LIKE', "%{$pesquisa}%");
                        });
                });
            })
            ->get();

        return view('clientes.servicos.index', compact('servicos'));
    }

    public function servicoCreate()
    {
        $clientes = Cliente::with('pessoa')->orderBy('id')->get();
        $funcionarios = Funcionario::orderBy('id')->get();
        $oficinas = DB::table('oficinas')->orderBy('nome')->get();

        return view('clientes.servicos.create', compact('clientes', 'funcionarios', 'oficinas'));
    }

    public function servicoStore(Request $request)
    {
        $placa = $request->input('placa');
        if (is_string($placa)) {
            $request->merge(['placa' => strtoupper($placa)]);
        }

        $validated = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'carro' => ['required', 'string', 'max:255'],
            'placa' => ['required', 'string', 'max:7', 'unique:carros,placa'],
            'ano' => ['required', 'integer', 'digits:4'],
            'descricao' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'numeric', 'min:0'],
            'funcionario_id' => ['required', 'exists:funcionarios,id'],
            'oficina_id' => ['required', 'exists:oficinas,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            $carro = Carro::create([
                'cliente_id' => $validated['cliente_id'],
                'modelo' => $validated['carro'],
                'placa' => $validated['placa'],
                'ano' => $validated['ano'],
            ]);

            $carro->ordensServico()->create([
                'funcionario_id' => $validated['funcionario_id'],
                'oficina_id' => $validated['oficina_id'],
                'descricao' => $validated['descricao'],
                'valor_total' => $validated['valor'],
                'numero' => (int) (DB::table('ordem_servicos')->max('numero') ?? 0) + 1,
                'data_abertura' => now()->toDateString(),
                'status' => 'Aberto',
            ]);
        });

        return redirect()->route('servicos')->with('success', 'Serviço cadastrado com sucesso.');
    }

    public function servicoEdit($id)
    {
        $servico = OrdemServico::with('carro.cliente.pessoa')->findOrFail($id);

        $funcionarios = Funcionario::all();
        $clientes = Cliente::all();
        $oficinas = Oficina::all();

        return view('clientes.servicos.edit', compact(
            'servico',
            'funcionarios',
            'clientes',
            'oficinas'
        ));
    }

    public function servicoUpdate(Request $request, $id)
    {
        $servico = OrdemServico::with('carro')->findOrFail($id);

        $validated = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'carro' => ['required', 'string', 'max:255'],
            'placa' => ['required', 'string', 'max:7', Rule::unique('carros', 'placa')->ignore($servico->carro_id)],
            'ano' => ['required', 'integer', 'digits:4'],
            'descricao' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'numeric', 'min:0'],
            'funcionario_id' => ['required', 'exists:funcionarios,id'],
            'oficina_id' => ['required', 'exists:oficinas,id'],
        ]);

        DB::transaction(function () use ($servico, $validated) {
            $servico->carro->update([
                'cliente_id' => $validated['cliente_id'],
                'modelo' => $validated['carro'],
                'placa' => strtoupper($validated['placa']),
                'ano' => $validated['ano'],
            ]);

            $servico->update([
                'descricao' => $validated['descricao'],
                'valor_total' => $validated['valor'],
                'funcionario_id' => $validated['funcionario_id'],
                'oficina_id' => $validated['oficina_id'],
            ]);
        });

        return redirect()->route('servicos')->with('success', 'Serviço atualizado com sucesso.');
    }

    public function serviceDestroy($id)
    {
        $servico = OrdemServico::findOrFail($id);
        $servico->delete();


        return redirect()->route('servicos')->with('success', 'Serviço removido com sucesso');
    }
}
