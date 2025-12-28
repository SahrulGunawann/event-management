<?php


namespace Google\Service\Vault;

class HeldOrgUnit extends \Google\Model
{
  
  public $holdTime;
  
  public $orgUnitId;

  
  public function setHoldTime($holdTime)
  {
    $this->holdTime = $holdTime;
  }
  
  public function getHoldTime()
  {
    return $this->holdTime;
  }
  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
}


class_alias(HeldOrgUnit::class, 'Google_Service_Vault_HeldOrgUnit');
