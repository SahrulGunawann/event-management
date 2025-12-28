<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTaskMetadataAdmin extends \Google\Model
{
  
  public $googleGroupEmail;
  
  public $userEmail;

  
  public function setGoogleGroupEmail($googleGroupEmail)
  {
    $this->googleGroupEmail = $googleGroupEmail;
  }
  
  public function getGoogleGroupEmail()
  {
    return $this->googleGroupEmail;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
}


class_alias(EnterpriseCrmEventbusProtoTaskMetadataAdmin::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTaskMetadataAdmin');
