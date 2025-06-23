<?php
namespace app\models;
use app\models\Opd;   
use app\models\Profile;   
use Da\User\Model\User as BaseUser;
use Yii;
class User extends BaseUser
{
   /**
     * Mendapatkan nama OPD dari profil user.
     * @return string|null
     */
    public function getOpdName(): ?string
    {
        return $this->profile && $this->profile->opd
            ? $this->profile->opd->nama_opd
            : null;
    }

    // getOpdId 
    public function getOpdId(): ?int
    {
        return $this->profile->opd_id ?? null;
    }

    /**
     * Mendapatkan nama role pertama dari user.
     * @return string|null
     */
    public function getRoleName(): ?string
    {
        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        return $roles ? key($roles) : null;
    }

    public function getRole()
    {
        $assignment = Yii::$app->authManager->getAssignments($this->id);
        return !empty($assignment) ? array_keys($assignment)[0] : null;
    }


    /**
     * Mengecek apakah user memiliki role tertentu.
     * @param string $roleName
     * @return bool
     */
    // public function hasRole(string $roleName): bool
    // {
    //     return Yii::$app->authManager->getAssignment($roleName, $this->id) !== null;
    // }
}