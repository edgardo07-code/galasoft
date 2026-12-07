<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\EmpresaDominio;
use App\Services\DomainDnsLookupException;
use App\Services\DomainTxtVerifier;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmpresaDominioController extends Controller
{
    public function index(TenantContext $tenant): View
    {
        $empresa = $this->empresa($tenant);

        return view('ajustes.dominios', [
            'empresa' => $empresa,
            'dominios' => $empresa->dominios()->orderByDesc('created_at')->get(),
            'platformDomain' => config('galasoft.platform_domain'),
        ]);
    }

    public function store(Request $request, TenantContext $tenant): RedirectResponse
    {
        $hostname = $request->input('hostname');
        if (is_string($hostname)) {
            $request->merge(['hostname' => strtolower(rtrim(trim($hostname), '.'))]);
        }

        $data = $request->validate([
            'hostname' => [
                'required',
                'string',
                'max:253',
                'regex:/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\\.)+[a-z]{2,63}$/i',
                'unique:empresa_dominios,hostname',
            ],
        ]);

        $platformDomain = strtolower((string) config('galasoft.platform_domain'));
        if ($data['hostname'] === $platformDomain || str_ends_with($data['hostname'], '.'.$platformDomain)) {
            return back()
                ->withInput()
                ->withErrors(['hostname' => 'Usa un dominio propio; los dominios de GalaSoft se asignan automáticamente.']);
        }

        $this->empresa($tenant)->dominios()->create([
            'hostname' => $data['hostname'],
            'verification_token' => Str::random(48),
        ]);

        return back()->with('status', 'Dominio agregado. Configura el registro TXT indicado y luego solicita la verificación.');
    }

    public function verify(
        string $empresa,
        EmpresaDominio $dominio,
        DomainTxtVerifier $verifier,
        TenantContext $tenant,
    ): RedirectResponse {
        $dominio = $this->empresa($tenant)->dominios()->findOrFail($dominio->id);

        if ($dominio->verified_at !== null) {
            return back()->with('status', 'El dominio ya está verificado.');
        }

        try {
            $verified = $verifier->hasVerificationToken($dominio->hostname, $dominio->verification_token);
        } catch (DomainDnsLookupException $exception) {
            report($exception);

            return back()->withErrors([
                'hostname' => 'No se pudo consultar DNS. Comprueba la conectividad e inténtalo de nuevo.',
            ]);
        }

        if (! $verified) {
            return back()->withErrors([
                'hostname' => 'No encontramos el registro TXT esperado. Revisa el nombre y el valor, espera la propagación DNS e inténtalo de nuevo.',
            ]);
        }

        $dominio->update(['verified_at' => now()]);

        return back()->with('status', 'Dominio verificado. La tienda ya puede resolverse desde este dominio cuando DNS y HTTPS estén configurados.');
    }

    public function destroy(string $empresa, EmpresaDominio $dominio, TenantContext $tenant): RedirectResponse
    {
        $this->empresa($tenant)->dominios()->findOrFail($dominio->id)->delete();

        return back()->with('status', 'Dominio eliminado de la empresa.');
    }

    private function empresa(TenantContext $tenant): Empresa
    {
        return $tenant->empresa() ?? abort(404);
    }
}
