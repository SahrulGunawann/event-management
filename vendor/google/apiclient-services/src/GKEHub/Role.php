<?php


namespace Google\Service\GKEHub;

class Role extends \Google\Model
{
  
  public $predefinedRole;

  
  public function setPredefinedRole($predefinedRole)
  {
    $this->predefinedRole = $predefinedRole;
  }
  
  public function getPredefinedRole()
  {
    return $this->predefinedRole;
  }
}


class_alias(Role::class, 'Google_Service_GKEHub_Role');
