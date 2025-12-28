<?php


namespace Google\Service\Vault;

class OrgUnitInfo extends \Google\Model
{
  
  public $orgUnitId;

  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
}


class_alias(OrgUnitInfo::class, 'Google_Service_Vault_OrgUnitInfo');
