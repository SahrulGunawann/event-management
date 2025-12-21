<?php


namespace Google\Service\Directory;

class RoleRolePrivileges extends \Google\Model
{
  
  public $privilegeName;
  
  public $serviceId;

  
  public function setPrivilegeName($privilegeName)
  {
    $this->privilegeName = $privilegeName;
  }
  
  public function getPrivilegeName()
  {
    return $this->privilegeName;
  }
  
  public function setServiceId($serviceId)
  {
    $this->serviceId = $serviceId;
  }
  
  public function getServiceId()
  {
    return $this->serviceId;
  }
}


class_alias(RoleRolePrivileges::class, 'Google_Service_Directory_RoleRolePrivileges');
