<?php


namespace Google\Service\CloudOSLogin;

class SignSshPublicKeyRequest extends \Google\Model
{
  
  public $appEngineInstance;
  
  public $computeInstance;
  
  public $serviceAccount;
  
  public $sshPublicKey;

  
  public function setAppEngineInstance($appEngineInstance)
  {
    $this->appEngineInstance = $appEngineInstance;
  }
  
  public function getAppEngineInstance()
  {
    return $this->appEngineInstance;
  }
  
  public function setComputeInstance($computeInstance)
  {
    $this->computeInstance = $computeInstance;
  }
  
  public function getComputeInstance()
  {
    return $this->computeInstance;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSshPublicKey($sshPublicKey)
  {
    $this->sshPublicKey = $sshPublicKey;
  }
  
  public function getSshPublicKey()
  {
    return $this->sshPublicKey;
  }
}


class_alias(SignSshPublicKeyRequest::class, 'Google_Service_CloudOSLogin_SignSshPublicKeyRequest');
