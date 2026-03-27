<?php

namespace App\Http\Controllers\Operator\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    private const MANAGED_ROLES = [
        'operator' => 'Operator',
    ];

    public function index()
    {
        return view('operator.accounts.index');
    }

    public function create()
    {
        return view('operator.accounts.create', $this->getFormOptions());
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);
        $payload = $this->preparePayload($validated);

        $account = User::create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'username' => $payload['username'],
            'password' => $payload['password'],
            'is_active' => $payload['is_active'],
        ]);

        $account->syncRoles([$payload['role']]);

        return redirect()
            ->route('operator.accounts.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $account)
    {
        $this->ensureManageable($account);

        return view('operator.accounts.edit', array_merge(
            ['account' => $account],
            $this->getFormOptions()
        ));
    }

    public function update(Request $request, User $account)
    {
        $this->ensureManageable($account);

        $validated = $this->validatePayload($request, $account->id);
        $payload = $this->preparePayload($validated);

        $updatePayload = [
            'name' => $payload['name'],
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'username' => $payload['username'],
            'is_active' => $payload['is_active'],
        ];

        if (filled($payload['password'] ?? null)) {
            $updatePayload['password'] = $payload['password'];
        }

        $account->update($updatePayload);
        $account->syncRoles([$payload['role']]);

        return redirect()
            ->route('operator.accounts.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $account)
    {
        $this->ensureManageable($account);

        if ((int) \Illuminate\Support\Facades\Auth::id() === (int) $account->id) {
            return redirect()
                ->route('operator.accounts.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        try {
            $account->delete();
        } catch (QueryException) {
            return redirect()
                ->route('operator.accounts.index')
                ->with('error', 'Akun tidak dapat dihapus karena masih berelasi dengan data lain.');
        }

        return redirect()
            ->route('operator.accounts.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        $passwordRule = $ignoreId
            ? ['nullable', 'string', 'min:8', 'max:255']
            : ['required', 'string', 'min:8', 'max:255'];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($ignoreId)],
            'password' => $passwordRule,
            'role' => ['required', Rule::in(array_keys(self::MANAGED_ROLES))],
            'is_active' => ['required', 'boolean'],
        ]);
    }

    private function preparePayload(array $validated): array
    {
        return [
            ...$validated,
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'phone' => filled($validated['phone'] ?? null) ? trim($validated['phone']) : null,
            'username' => Str::lower(trim($validated['username'])),
            'is_active' => filter_var($validated['is_active'], FILTER_VALIDATE_BOOLEAN),
        ];
    }

    private function getFormOptions(): array
    {
        $roleOptions = collect(self::MANAGED_ROLES)
            ->map(fn (string $label, string $value) => [
                'value' => $value,
                'label' => $label,
            ])
            ->values()
            ->all();

        return compact('roleOptions');
    }

    private function ensureManageable(User $account): void
    {

        $roleNames = $account->roles->pluck('name');
        if ($roleNames->isNotEmpty() && $roleNames->diff(array_keys(self::MANAGED_ROLES))->isNotEmpty()) {
            abort(404);
        }
    }
}
