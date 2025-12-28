<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1AccessTuple extends \Google\Model
{
  
  public $fullResourceName;
  
  public $permission;
  
  public $principal;

  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
}


class_alias(GoogleCloudPolicysimulatorV1AccessTuple::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1AccessTuple');
