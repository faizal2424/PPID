<?php
use yii\db\Migration;
use Da\User\Helper\AuthHelper;
use yii\helpers\Console;

class m250509_145701_init_rbac_roles_permissions extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // Clear existing RBAC data
        $auth->removeAll();

        // Create Permissions
        $accessAll = $auth->createPermission('accessAll');
        $accessAll->description = 'Access all features';
        $auth->add($accessAll);

        $layananPpid = $auth->createPermission('layananPpid');
        $layananPpid->description = 'Access PPID Services';
        $auth->add($layananPpid);

        $laporanPpid = $auth->createPermission('laporanPpid');
        $laporanPpid->description = 'Access PPID Reports';
        $auth->add($laporanPpid);

        $manajemenSkPpid = $auth->createPermission('manajemenSkPpid');
        $manajemenSkPpid->description = 'Manage SK PPID';
        $auth->add($manajemenSkPpid);

        $manajemenOpd = $auth->createPermission('manajemenOpd');
        $manajemenOpd->description = 'Manage OPD/Unit Kerja';
        $auth->add($manajemenOpd);

        $verifikasiPpidStaff = $auth->createPermission('verifikasiPpidStaff');
        $verifikasiPpidStaff->description = 'Verify PPID Staff Requests';
        $auth->add($verifikasiPpidStaff);

        $verifikasiPpidOpd = $auth->createPermission('verifikasiPpidOpd');
        $verifikasiPpidOpd->description = 'Verify PPID Dinas/OPD Requests';
        $auth->add($verifikasiPpidOpd);

        $layananPpidDinas = $auth->createPermission('layananPpidDinas');
        $layananPpidDinas->description = 'Access PPID Services for Own Dinas';
        $auth->add($layananPpidDinas);

        $laporanPpidDinas = $auth->createPermission('laporanPpidDinas');
        $laporanPpidDinas->description = 'Access PPID Reports for Own Dinas';
        $auth->add($laporanPpidDinas);

        $updateOwnPpidRequest = $auth->createPermission('updateOwnPpidRequest');
        $updateOwnPpidRequest->description = 'Update Own PPID Request';
        $auth->add($updateOwnPpidRequest);

        // Create Rule for PPID Dinas/OPD
        $rule = new \app\rbac\OwnRequestRule();
        $auth->add($rule);
        $updateOwnRequestRule->ruleName = $rule->name;
        $auth->update($updateOwnRequestRule->name, $updateOwnRequestRule);

        // Create Roles
        $superadmin = $auth->createRole('superadmin');
        $superadmin->description = 'Superadmin Role';
        $auth->add($superadmin);

        $ppidUtama = $auth->createRole('ppidUtama');
        $ppidUtama->description = 'PPID Utama Role';
        $auth->add($ppidUtama);

        $ppidStaff = $auth->createRole('ppidStaff');
        $ppidStaff->description = 'PPID Staff Role';
        $auth->add($ppidStaff);

        $ppidDinas = $auth->createRole('ppidDinas');
        $ppidDinas->description = 'PPID Dinas/OPD Role';
        $auth->add($ppidDinas);

        // Assign Permissions to Roles
        // Superadmin
        $auth->addChild($superadmin, $accessAll);

        // PPID Utama
        $auth->addChild($ppidUtama, $layananPpid);
        $auth->addChild($ppidUtama, $laporanPpid);
        $auth->addChild($ppidUtama, $manajemenSkPpid);
        $auth->addChild($ppidUtama, $manajemenOpd);
        $auth->addChild($ppidUtama, $verifikasiPpidStaff);
        $auth->addChild($ppidUtama, $verifikasiPpidOpd);

        // PPID Staff
        $auth->addChild($ppidStaff, $layananPpid);
        $auth->addChild($ppidStaff, $laporanPpid);
        $auth->addChild($ppidStaff, $manajemenSkPpid);
        $auth->addChild($ppidStaff, $manajemenOpd);

        // PPID Dinas/OPD
        $auth->addChild($ppidDinas, $layananPpidDinas);
        $auth->addChild($ppidDinas, $laporanPpidDinas);
        $auth->addChild($ppidDinas, $updateOwnPpidRequest);

        // Assign Superadmin to a user (example)
        $user = \Da\User\Model\User::findOne(['username' => 'admin']);
        if ($user) {
            $auth->assign($superadmin, $user->id);
        }

        Console::output('RBAC setup completed.');
    }

    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
        Console::output('RBAC data removed.');
    }
}
