<?php use App\Framework\Auth; ?>
<?php use App\Framework\Roles; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold page-title mb-1">Users</h1>
        <div class="text-secondary">Manage user roles and accounts.</div>
    </div>
</div>

<div class="card border-0 shadow-soft overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th class="ps-4">User</th>
                <th>Email</th>
                <th style="width: 260px;">Role</th>
                <th class="text-end pe-4" style="width: 140px;">Delete</th>
            </tr>
            </thead>
            <tbody>

            <?php $myId = Auth::isLoggedIn() ? (int)Auth::user()['id'] : 0; ?>

            <?php foreach ($users as $user): ?>
                <?php $isMe = ((int)$user['id'] === $myId); ?>
                <tr>
                    <td class="ps-4">
                        <div class="fw-semibold d-flex align-items-center gap-2">
                            <span><?= htmlspecialchars($user['name']) ?></span>

                            <?php if ($user['role'] === Roles::ADMIN): ?>
                                <span class="badge text-bg-dark rounded-pill">admin</span>
                            <?php elseif ($user['role'] === Roles::OWNER): ?>
                                <span class="badge text-bg-primary rounded-pill">owner</span>
                            <?php else: ?>
                                <span class="badge text-bg-light border rounded-pill">customer</span>
                            <?php endif; ?>

                            <?php if ($isMe): ?>
                                <span class="badge text-bg-light border rounded-pill">you</span>
                            <?php endif; ?>
                        </div>
                    </td>

                    <td>
                        <div class="text-break"><?= htmlspecialchars($user['email']) ?></div>
                    </td>

                    <td>
                        <form method="POST"
                              action="/admin/users/<?= htmlspecialchars((string)$user['id']) ?>/role"
                              class="d-flex gap-2">
                            <select class="form-select form-select-sm" name="role" <?= $isMe ? 'disabled' : '' ?>>
                                <option value="<?= Roles::CUSTOMER ?>" <?= $user['role'] === Roles::CUSTOMER ? 'selected' : '' ?>>customer</option>
                                <option value="<?= Roles::OWNER ?>" <?= $user['role'] === Roles::OWNER ? 'selected' : '' ?>>owner</option>
                                <option value="<?= Roles::ADMIN ?>" <?= $user['role'] === Roles::ADMIN ? 'selected' : '' ?>>admin</option>
                            </select>

                            <button class="btn btn-sm btn-outline-primary" type="submit" <?= $isMe ? 'disabled' : '' ?>>
                                Save
                            </button>
                        </form>

                        <?php if ($isMe): ?>
                            <div class="text-secondary small mt-1">You can’t change your own role.</div>
                        <?php endif; ?>
                    </td>

                    <td class="text-end pe-4">
                        <form method="POST"
                              action="/admin/users/<?= htmlspecialchars((string)$user['id']) ?>/delete"
                              class="d-inline">
                            <button class="btn btn-sm btn-outline-danger"
                                    type="submit"
                                    <?= $isMe ? 'disabled' : '' ?>
                                    onclick="return confirm('Delete this user?');">
                                Delete
                            </button>
                        </form>

                        <?php if ($isMe): ?>
                            <div class="text-secondary small mt-1">You can’t delete yourself.</div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</div>