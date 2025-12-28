<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1AppleDeveloperId extends \Google\Model
{
  
  public $keyId;
  
  public $privateKey;
  
  public $teamId;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
  
  public function setPrivateKey($privateKey)
  {
    $this->privateKey = $privateKey;
  }
  
  public function getPrivateKey()
  {
    return $this->privateKey;
  }
  
  public function setTeamId($teamId)
  {
    $this->teamId = $teamId;
  }
  
  public function getTeamId()
  {
    return $this->teamId;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1AppleDeveloperId::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1AppleDeveloperId');
