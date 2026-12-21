<?php
defined('APP') || exit;
$participants = rows("
    SELECT u.id, u.first_name, u.middle_name, u.last_name, u.username, u.email, u.phone, u.source,
           (SELECT COUNT(*) FROM registrations r2 WHERE r2.user_id = u.id) AS reg_all,
           (SELECT COUNT(*) FROM registrations r WHERE r.user_id = u.id AND r.status <> 'Cancelled') AS reg_total
    FROM users u
    WHERE u.role = 'participant'
    ORDER BY u.last_name, u.first_name");
?>
    <div class="box">
        <h3>Add New Participant</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <div class="two-col">
                <div>
                    <label>First Name</label>
                    <input type="text" name="first_name" maxlength="50" required>

                    <label>Middle Name <small>(optional)</small></label>
                    <input type="text" name="middle_name" maxlength="50">

                    <label>Last Name</label>
                    <input type="text" name="last_name" maxlength="50" required>

                    <label>Username</label>
                    <input type="text" name="username" required>

                    <label>Password (min. 6 characters)</label>
                    <input type="password" name="password" minlength="6" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>

                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="09171234567 or +639171234567"
                           pattern="(09|\+639)[0-9]{9}" title="Philippine mobile number starting with 09 or +63" required>

                    <button type="submit" name="add_participant" class="btn-green" style="margin-top:19px;">Save Participant</button>
                </div>
            </div>
        </form>
    </div>

    <div class="box">
        <div class="box-head"><h3>Participants (<?= count($participants) ?>)</h3></div>
        <input type="text" data-filter="#participantTable" placeholder="Search participants by ID, name, username, email or phone...">
        <div class="scroll scroll-x">
            <table id="participantTable">
                <tr><th>ID</th><th>First Name</th><th>Middle Name</th><th>Last Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Registrations</th><th>Action</th></tr>
                <?php foreach ($participants as $p): ?>
                <tr>
                    <td><?= sprintf('P-%05d', $p['id']) ?></td>
                    <td><strong><?= e($p['first_name']) ?></strong></td>
                    <td><?= e($p['middle_name']) ?></td>
                    <td><strong><?= e($p['last_name']) ?></strong></td>
                    <td><?= e($p['username']) ?></td>
                    <td><?= e($p['email']) ?></td>
                    <td><?= e($p['phone']) ?></td>
                    <td><?= $p['reg_total'] ?></td>
                    <td class="actions">
                        <button type="button" class="btn-blue btn-sm" data-info="<?= e(json_encode($p)) ?>" onclick="openEditParticipant(this)">Edit</button>
                        <?php if ($p['source'] !== 'signup' && !$p['reg_all']): ?>
                        <form method="POST" class="inline" data-confirm="Delete this participant?"><?= csrf_field() ?><button name="delete_participant" value="<?= $p['id'] ?>" class="btn-red btn-sm">Delete</button></form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

<div id="editParticipantBox" class="modal">
    <div class="modal-content modal-wide">
        <h3>Edit Participant</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="user_id" id="epId">

            <label>First Name</label>
            <input type="text" name="first_name" id="epFirst" maxlength="50" required>

            <label>Middle Name <small>(optional)</small></label>
            <input type="text" name="middle_name" id="epMiddle" maxlength="50">

            <label>Last Name</label>
            <input type="text" name="last_name" id="epLast" maxlength="50" required>

            <label>Username</label>
            <input type="text" name="username" id="epUsername" required>

            <label>Email</label>
            <input type="email" name="email" id="epEmail">

            <label>Phone Number</label>
            <input type="text" name="phone" id="epPhone" pattern="((09|\+639)[0-9]{9})?" title="Philippine mobile number starting with 09 or +63">

            <label>New Password <small>(leave blank to keep the current password)</small></label>
            <input type="password" name="password" id="epPassword" minlength="6" autocomplete="new-password">

            <button type="submit" name="edit_participant" class="btn-green">Save Changes</button>
            <button type="button" class="btn-grey btn-full" onclick="closeBox('editParticipantBox')">Close</button>
        </form>
    </div>
</div>

<script>
function closeBox(id) {
    document.getElementById(id).style.display = 'none';
}

function openEditParticipant(btn) {
    var d = JSON.parse(btn.dataset.info);
    document.getElementById('epId').value = d.id;
    document.getElementById('epFirst').value = d.first_name || '';
    document.getElementById('epMiddle').value = d.middle_name || '';
    document.getElementById('epLast').value = d.last_name || '';
    document.getElementById('epUsername').value = d.username || '';
    document.getElementById('epEmail').value = /@participants\.workshop\.local$/.test(d.email) ? '' : (d.email || '');
    document.getElementById('epPhone').value = d.phone || '';
    document.getElementById('epPassword').value = '';
    document.getElementById('editParticipantBox').style.display = 'flex';
}

</script>
