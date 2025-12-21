<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoSuspensionAuthPermissionsGaiaIdentity extends \Google\Model
{
  
  public $emailAddress;
  
  public $gaiaId;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setGaiaId($gaiaId)
  {
    $this->gaiaId = $gaiaId;
  }
  
  public function getGaiaId()
  {
    return $this->gaiaId;
  }
}


class_alias(EnterpriseCrmEventbusProtoSuspensionAuthPermissionsGaiaIdentity::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoSuspensionAuthPermissionsGaiaIdentity');
