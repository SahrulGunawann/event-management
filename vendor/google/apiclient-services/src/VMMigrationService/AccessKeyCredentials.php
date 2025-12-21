<?php


namespace Google\Service\VMMigrationService;

class AccessKeyCredentials extends \Google\Model
{
  
  public $accessKeyId;
  
  public $secretAccessKey;
  
  public $sessionToken;

  
  public function setAccessKeyId($accessKeyId)
  {
    $this->accessKeyId = $accessKeyId;
  }
  
  public function getAccessKeyId()
  {
    return $this->accessKeyId;
  }
  
  public function setSecretAccessKey($secretAccessKey)
  {
    $this->secretAccessKey = $secretAccessKey;
  }
  
  public function getSecretAccessKey()
  {
    return $this->secretAccessKey;
  }
  
  public function setSessionToken($sessionToken)
  {
    $this->sessionToken = $sessionToken;
  }
  
  public function getSessionToken()
  {
    return $this->sessionToken;
  }
}


class_alias(AccessKeyCredentials::class, 'Google_Service_VMMigrationService_AccessKeyCredentials');
