@extends('layouts.admin-panel')

@section('title', 'Pengguna')

@section('content')
    <div class="page-head">
        <h1>Pengguna</h1>
        <button class="btn" id="openUserForm" type="button">Tambah Pengguna</button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th><input type="checkbox"></th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody id="usersTable">
                <tr><td colspan="6">Memuat data pengguna...</td></tr>
            </tbody>
        </table>
    </div>
@endsection

@section('modals')
    <div class="modal-backdrop" id="userFormModal">
        <div class="modal detail-modal">
            <div class="detail-head">
                <h2>Tambah Pengguna</h2>
                <button class="close" id="closeUserForm" type="button">x</button>
            </div>

            <form class="form-grid" id="addUserForm">
                <div class="field">
                    <label for="name">Nama</label>
                    <input id="name" name="name" type="text" autocomplete="name" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required>
                </div>

                <div class="field">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="pengguna">Pengguna</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                </div>

                <p class="form-message" id="userFormMessage"></p>

                <div class="modal-actions">
                    <button class="btn light" id="cancelUserForm" type="button">Batal</button>
                    <button class="btn" id="saveUser" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const usersTable = document.querySelector('#usersTable');
        const userFormModal = document.querySelector('#userFormModal');
        const openUserForm = document.querySelector('#openUserForm');
        const closeUserForm = document.querySelector('#closeUserForm');
        const cancelUserForm = document.querySelector('#cancelUserForm');
        const addUserForm = document.querySelector('#addUserForm');
        const userFormMessage = document.querySelector('#userFormMessage');
        const saveUser = document.querySelector('#saveUser');

        function roleLabel(role) {
            return role === 'admin' ? 'Admin' : 'Pengguna';
        }

        function showUserFormMessage(text, type = 'error') {
            userFormMessage.textContent = text;
            userFormMessage.className = `form-message show ${type}`;
        }

        function resetUserForm() {
            addUserForm.reset();
            userFormMessage.textContent = '';
            userFormMessage.className = 'form-message';
            saveUser.disabled = false;
            saveUser.textContent = 'Simpan';
        }

        function createUserRow(user) {
            const row = document.createElement('tr');
            const role = roleLabel(user.role);

            row.innerHTML = `
                <td><input type="checkbox"></td>
                <td><strong></strong><br><small></small></td>
                <td></td>
                <td></td>
                <td><span class="pill"></span></td>
                <td><button class="action-btn" type="button">Edit</button> <button class="action-btn" type="button">Del</button></td>
            `;

            row.querySelector('strong').textContent = user.name;
            row.querySelector('small').textContent = role === 'Admin' ? 'Administrator' : role;
            row.children[2].textContent = user.email;
            row.children[3].textContent = role;

            const status = row.querySelector('.pill');
            status.textContent = role;
            if (user.role === 'admin') status.classList.add('admin');

            return row;
        }

        async function loadUsers() {
            try {
                const response = await authFetch('/api/admin/users');
                const data = await response.json();

                if (! response.ok) {
                    usersTable.innerHTML = '<tr><td colspan="6">Data pengguna tidak dapat dimuat.</td></tr>';
                    return;
                }

                usersTable.innerHTML = '';
                data.users.forEach((user) => usersTable.appendChild(createUserRow(user)));

                if (data.users.length === 0) {
                    usersTable.innerHTML = '<tr><td colspan="6">Belum ada pengguna.</td></tr>';
                }
            } catch (error) {
                usersTable.innerHTML = '<tr><td colspan="6">Tidak dapat menghubungi server.</td></tr>';
            }
        }

        openUserForm.addEventListener('click', () => {
            resetUserForm();
            userFormModal.classList.add('show');
        });

        closeUserForm.addEventListener('click', () => userFormModal.classList.remove('show'));
        cancelUserForm.addEventListener('click', () => userFormModal.classList.remove('show'));
        userFormModal.addEventListener('click', (event) => {
            if (event.target === userFormModal) userFormModal.classList.remove('show');
        });

        addUserForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            saveUser.disabled = true;
            saveUser.textContent = 'Menyimpan...';
            showUserFormMessage('Menyimpan pengguna...', 'success');

            try {
                const payload = Object.fromEntries(new FormData(addUserForm));
                const response = await authFetch('/api/admin/users', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const data = await response.json();

                if (! response.ok) {
                    const error = data.message || Object.values(data.errors || {})[0]?.[0] || 'Pengguna gagal ditambahkan.';
                    showUserFormMessage(error);
                    saveUser.disabled = false;
                    saveUser.textContent = 'Simpan';
                    return;
                }

                usersTable.querySelector('[colspan]')?.closest('tr')?.remove();
                usersTable.prepend(createUserRow(data.user));
                showUserFormMessage(data.message, 'success');

                setTimeout(() => {
                    userFormModal.classList.remove('show');
                    resetUserForm();
                }, 700);
            } catch (error) {
                showUserFormMessage('Tidak dapat menghubungi server.');
                saveUser.disabled = false;
                saveUser.textContent = 'Simpan';
            }
        });

        loadUsers();
    </script>
@endsection
