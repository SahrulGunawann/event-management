<?php


namespace Google\Service\CloudIdentity;

class TransitiveMembershipRole extends \Google\Model
{
  
  public $role;

  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(TransitiveMembershipRole::class, 'Google_Service_CloudIdentity_TransitiveMembershipRole');
