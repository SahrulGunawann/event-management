<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoSuspensionAuthPermissions extends \Google\Model
{
  protected $gaiaIdentityType = EnterpriseCrmEventbusProtoSuspensionAuthPermissionsGaiaIdentity::class;
  protected $gaiaIdentityDataType = '';
  protected $googleGroupType = EnterpriseCrmEventbusProtoSuspensionAuthPermissionsGaiaIdentity::class;
  protected $googleGroupDataType = '';
  
  public $loasRole;
  
  public $mdbGroup;

  
  public function setGaiaIdentity(EnterpriseCrmEventbusProtoSuspensionAuthPermissionsGaiaIdentity $gaiaIdentity)
  {
    $this->gaiaIdentity = $gaiaIdentity;
  }
  
  public function getGaiaIdentity()
  {
    return $this->gaiaIdentity;
  }
  
  public function setGoogleGroup(EnterpriseCrmEventbusProtoSuspensionAuthPermissionsGaiaIdentity $googleGroup)
  {
    $this->googleGroup = $googleGroup;
  }
  
  public function getGoogleGroup()
  {
    return $this->googleGroup;
  }
  
  public function setLoasRole($loasRole)
  {
    $this->loasRole = $loasRole;
  }
  
  public function getLoasRole()
  {
    return $this->loasRole;
  }
  
  public function setMdbGroup($mdbGroup)
  {
    $this->mdbGroup = $mdbGroup;
  }
  
  public function getMdbGroup()
  {
    return $this->mdbGroup;
  }
}


class_alias(EnterpriseCrmEventbusProtoSuspensionAuthPermissions::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoSuspensionAuthPermissions');
