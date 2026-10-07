<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public string $roleFilter = 'all';

    // Create Modal
    public bool $showCreateModal = false;
    public string $newName = '';
    public string $newEmail = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';
    public string $newRole = 'user';

    // Edit Modal
    public bool $showEditModal = false;
    public ?int $editUserId = null;
    public string $editName = '';
    public string $editEmail = '';
    public string $editRole = 'user';
    public string $editPassword = '';

    // Delete Modal
    public bool $showDeleteModal = false;
    public ?int $deleteUserId = null;
    public string $deleteUserName = '';

    public function with(): array
    {
        $query = User::query();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->roleFilter === 'admin') {
            $query->where(function ($q) {
                $q->where('role', 'admin')->orWhere('id', 1);
            });
        } elseif ($this->roleFilter === 'user') {
            $query->where('role', 'user')->where('id', '!=', 1);
        }

        $users = $query->orderBy('id', 'asc')->paginate(12);

        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->orWhere('id', 1)->count();
        $totalStandardUsers = User::where('role', 'user')->where('id', '!=', 1)->count();
        $primaryAdmin = User::find(1);

        return [
            'users' => $users,
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'totalStandardUsers' => $totalStandardUsers,
            'primaryAdmin' => $primaryAdmin,
        ];
    }

    public function openCreateModal(): void
    {
        $this->reset(['newName', 'newEmail', 'newPassword', 'newPasswordConfirmation', 'newRole']);
        $this->newRole = 'user';
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
    }

    public function createUser(): void
    {
        $this->validate([
            'newName' => ['required', 'string', 'max:255'],
            'newEmail' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'newPassword' => ['required', 'string', 'min:8', 'same:newPasswordConfirmation'],
            'newRole' => ['required', 'in:admin,user'],
        ], [
            'newName.required' => 'Please enter the user full name.',
            'newEmail.required' => 'Please enter a valid email address.',
            'newEmail.unique' => 'An account with this email already exists.',
            'newPassword.min' => 'Password must be at least 8 characters.',
            'newPassword.same' => 'Password confirmation does not match.',
        ]);

        User::create([
            'name' => $this->newName,
            'email' => strtolower(trim($this->newEmail)),
            'password' => Hash::make($this->newPassword),
            'role' => $this->newRole,
        ]);

        $this->showCreateModal = false;
        $this->reset(['newName', 'newEmail', 'newPassword', 'newPasswordConfirmation', 'newRole']);
        session()->flash('success', 'User account created successfully.');
    }

    public function openEditModal(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editUserId = $user->id;
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editRole = (int) $user->id === 1 ? 'admin' : ($user->role ?: 'user');
        $this->editPassword = '';
        $this->showEditModal = true;
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
    }

    public function updateUser(): void
    {
        $user = User::findOrFail($this->editUserId);

        $this->validate([
            'editName' => ['required', 'string', 'max:255'],
            'editEmail' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'editRole' => ['required', 'in:admin,user'],
            'editPassword' => ['nullable', 'string', 'min:8'],
        ]);

        // Security check: ID 1 is the immutable Master Admin
        if ((int) $user->id === 1) {
            $this->editRole = 'admin';
        }

        $user->name = $this->editName;
        $user->email = strtolower(trim($this->editEmail));
        $user->role = $this->editRole;

        if (!empty($this->editPassword)) {
            $user->password = Hash::make($this->editPassword);
        }

        $user->save();

        $this->showEditModal = false;
        session()->flash('success', 'User details updated successfully.');
    }

    public function toggleRole(int $id): void
    {
        if ((int) $id === 1) {
            session()->flash('error', 'Security protection: The Primary Master Administrator (User ID 1) cannot be demoted.');
            return;
        }

        if ((int) $id === (int) auth()->id()) {
            session()->flash('error', 'You cannot change your own administrator role while currently logged in.');
            return;
        }

        $user = User::findOrFail($id);
        $newRole = $user->role === 'admin' ? 'user' : 'admin';
        $user->role = $newRole;
        $user->save();

        $statusText = $newRole === 'admin' ? 'promoted to Administrator' : 'demoted to Standard User';
        session()->flash('success', "{$user->name} has been {$statusText}.");
    }

    public function confirmDelete(int $id): void
    {
        if ((int) $id === 1) {
            session()->flash('error', 'Critical protection: The Primary Master Administrator account (User ID 1) cannot be deleted.');
            return;
        }

        if ((int) $id === (int) auth()->id()) {
            session()->flash('error', 'Security protection: You cannot delete your own active administrator account.');
            return;
        }

        $user = User::findOrFail($id);
        $this->deleteUserId = $user->id;
        $this->deleteUserName = $user->name . ' (' . $user->email . ')';
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deleteUserId = null;
        $this->deleteUserName = '';
    }

    public function deleteUser(): void
    {
        if (!$this->deleteUserId || (int) $this->deleteUserId === 1 || (int) $this->deleteUserId === (int) auth()->id()) {
            session()->flash('error', 'Unable to delete this protected user account.');
            $this->closeDeleteModal();
            return;
        }

        $user = User::findOrFail($this->deleteUserId);
        $name = $user->name;
        $user->delete();

        $this->closeDeleteModal();
        session()->flash('success', "Account for {$name} has been permanently removed.");
    }
};
?>

<div class="space-y-6 max-w-7xl pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-lg">
                    👥
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">User Management &amp; Roles</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Control administrative access, manage customer accounts, and prevent unauthorized admin privileges.</p>
                </div>
            </div>
        </div>
        <button wire:click="openCreateModal" type="button" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition hover:shadow">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New User / Staff
        </button>
    </div>

    <!-- Alert Messages -->
    @if (session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-emerald-800 dark:text-emerald-300 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800/60 text-red-800 dark:text-red-300 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Statistics Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700/60 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-xl font-bold">
                👥
            </div>
            <div>
                <span class="text-xs text-gray-400 font-medium block">Total Accounts</span>
                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalUsers }}</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700/60 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xl font-bold">
                🛡️
            </div>
            <div>
                <span class="text-xs text-gray-400 font-medium block">Administrators</span>
                <span class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $totalAdmins }}</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700/60 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl font-bold">
                👤
            </div>
            <div>
                <span class="text-xs text-gray-400 font-medium block">Store Customers / Users</span>
                <span class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $totalStandardUsers }}</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-amber-200 dark:border-amber-800/40 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl font-bold">
                👑
            </div>
            <div class="truncate">
                <span class="text-[11px] text-amber-600 dark:text-amber-400 font-bold block uppercase tracking-wider">Primary Master Admin</span>
                <span class="text-xs font-semibold text-gray-800 dark:text-gray-200 block truncate">{{ $primaryAdmin?->email ?? 'User ID 1' }}</span>
                <span class="text-[10px] text-gray-400">Locked &amp; Protected</span>
            </div>
        </div>
    </div>

    <!-- Security Information Banner -->
    <div class="p-4 rounded-2xl bg-indigo-50/60 dark:bg-indigo-950/30 border border-indigo-100 dark:border-indigo-900/40 text-xs text-indigo-900 dark:text-indigo-200 flex items-start gap-3">
        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="space-y-1">
            <p class="font-bold">Strict Registration Security Policy Active:</p>
            <p class="text-gray-600 dark:text-gray-300">
                Any customer registering via the public storefront automatically receives the <span class="font-bold text-emerald-600">user</span> role and is restricted from the admin panel. Only existing administrators have the power to promote users or assign administrative access from this dashboard.
            </p>
        </div>
    </div>

    <!-- Filter and Search Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white dark:bg-gray-800 p-4 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60">
        <div class="relative w-full sm:w-80">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 1114 0z"/>
            </svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or email address..."
                   class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
            <label class="text-xs text-gray-500 font-medium">Role Filter:</label>
            <select wire:model.live="roleFilter" class="text-xs rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 text-gray-900 dark:text-white py-2 pl-3 pr-8 focus:ring-2 focus:ring-indigo-500">
                <option value="all">All Roles ({{ $totalUsers }})</option>
                <option value="admin">Administrators Only ({{ $totalAdmins }})</option>
                <option value="user">Standard Users / Customers Only ({{ $totalStandardUsers }})</option>
            </select>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50 dark:bg-gray-900/60 text-[11px] uppercase tracking-wider text-gray-400 border-b border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="py-3.5 px-4 font-semibold">User</th>
                        <th class="py-3.5 px-4 font-semibold">Email</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Role / Access</th>
                        <th class="py-3.5 px-4 font-semibold">Joined Date</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/60">
                    @forelse ($users as $user)
                        @php
                            $isPrimary = (int) $user->id === 1;
                            $isCurrentAuth = (int) $user->id === (int) auth()->id();
                            $isAdmin = $user->isAdmin();
                        @endphp
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition">
                            <!-- User Avatar & Name -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs {{ $isPrimary ? 'bg-amber-100 text-amber-700 border border-amber-300' : ($isAdmin ? 'bg-indigo-100 text-indigo-700 border border-indigo-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300') }}">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 dark:text-white flex items-center gap-1.5">
                                            <span>{{ $user->name }}</span>
                                            @if($isPrimary)
                                                <span class="text-xs" title="Master Super Administrator">👑</span>
                                            @endif
                                            @if($isCurrentAuth)
                                                <span class="text-[9px] px-1.5 py-0.5 rounded bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-semibold">(You)</span>
                                            @endif
                                        </div>
                                        <span class="text-[10px] text-gray-400">User ID #{{ $user->id }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="py-3.5 px-4 font-mono text-gray-600 dark:text-gray-300">
                                {{ $user->email }}
                            </td>

                            <!-- Role Badge -->
                            <td class="py-3.5 px-4 text-center">
                                @if ($isPrimary)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-300 dark:border-amber-700/60 shadow-xs">
                                        👑 Primary Master Admin
                                    </span>
                                @elseif ($user->role === 'admin')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-800 dark:bg-indigo-950/60 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-700/60">
                                        🛡️ Administrator
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60">
                                        👤 Customer / User
                                    </span>
                                @endif
                            </td>

                            <!-- Created At -->
                            <td class="py-3.5 px-4 text-gray-400 text-[11px]">
                                {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Pre-existing' }}
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Role Toggle (Promote/Demote) -->
                                    @if (!$isPrimary && !$isCurrentAuth)
                                        <button type="button" wire:click="toggleRole({{ $user->id }})"
                                                wire:confirm="Are you sure you want to change the role for {{ $user->name }} to {{ $user->role === 'admin' ? 'Customer / Standard User' : 'Administrator' }}?"
                                                class="px-2.5 py-1 text-[11px] font-semibold rounded-lg border transition {{ $user->role === 'admin' ? 'border-amber-300 text-amber-700 hover:bg-amber-50 dark:hover:bg-amber-950/30' : 'border-indigo-300 text-indigo-700 hover:bg-indigo-50 dark:hover:bg-indigo-950/30' }}">
                                            {{ $user->role === 'admin' ? 'Demote to User' : 'Make Admin' }}
                                        </button>
                                    @endif

                                    <!-- Edit -->
                                    <button type="button" wire:click="openEditModal({{ $user->id }})" class="p-1.5 text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Edit user details">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>

                                    <!-- Delete -->
                                    @if (!$isPrimary && !$isCurrentAuth)
                                        <button type="button" wire:click="confirmDelete({{ $user->id }})" class="p-1.5 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50 dark:hover:bg-red-950/30 transition" title="Delete account">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400">
                                No users matched your search criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100 dark:border-gray-700">
            {{ $users->links() }}
        </div>
    </div>

    <!-- CREATE USER MODAL -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <span>👤 Add New User Account</span>
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit="createUser" class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                        <input type="text" wire:model="newName" placeholder="e.g. Sara Tariq" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                        @error('newName') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                        <input type="email" wire:model="newEmail" placeholder="sara@example.com" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                        @error('newEmail') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Account Role</label>
                        <select wire:model="newRole" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                            <option value="user">👤 Customer / Standard User (No Admin Access)</option>
                            <option value="admin">🛡️ Administrator (Full Dashboard Access)</option>
                        </select>
                        @error('newRole') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Password</label>
                            <input type="password" wire:model="newPassword" placeholder="Min 8 characters" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                            @error('newPassword') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                            <input type="password" wire:model="newPasswordConfirmation" placeholder="Re-type password" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 dark:border-gray-700 flex items-center justify-end gap-2">
                        <button type="button" wire:click="closeCreateModal" class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">
                            Create Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- EDIT USER MODAL -->
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-md w-full shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <span>✏️ Edit User #{{ $editUserId }}</span>
                    </h3>
                    <button type="button" wire:click="closeEditModal" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit="updateUser" class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                        <input type="text" wire:model="editName" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                        @error('editName') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                        <input type="email" wire:model="editEmail" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                        @error('editEmail') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Role / Permissions</label>
                        @if((int) $editUserId === 1)
                            <div class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 text-xs text-amber-800 dark:text-amber-300 font-semibold flex items-center gap-2">
                                <span>👑 Locked as Primary Master Administrator (User ID 1)</span>
                            </div>
                        @else
                            <select wire:model="editRole" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                                <option value="user">👤 Customer / Standard User (Storefront only)</option>
                                <option value="admin">🛡️ Administrator (Full Dashboard Access)</option>
                            </select>
                        @endif
                        @error('editRole') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Reset Password (Optional)</label>
                        <input type="password" wire:model="editPassword" placeholder="Leave empty to keep existing password" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500">
                        @error('editPassword') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-3 border-t border-gray-100 dark:border-gray-700 flex items-center justify-end gap-2">
                        <button type="button" wire:click="closeEditModal" class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- DELETE CONFIRMATION MODAL -->
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-gray-100 dark:border-gray-700 text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 mx-auto flex items-center justify-center text-xl font-bold">
                    🗑️
                </div>
                <div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Delete User Account?</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Are you sure you want to permanently delete <strong class="text-gray-800 dark:text-gray-200">{{ $deleteUserName }}</strong>? This action cannot be reversed.
                    </p>
                </div>
                <div class="flex items-center justify-center gap-2 pt-2">
                    <button type="button" wire:click="closeDeleteModal" class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                        Cancel
                    </button>
                    <button type="button" wire:click="deleteUser" class="px-5 py-2 rounded-xl text-xs font-bold bg-red-600 hover:bg-red-700 text-white shadow-sm">
                        Delete Account
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
