<?php


namespace Google\Service\CloudBuild;

class Secret extends \Google\Model
{
  
  public $kmsKeyName;
  
  public $secretEnv;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setSecretEnv($secretEnv)
  {
    $this->secretEnv = $secretEnv;
  }
  
  public function getSecretEnv()
  {
    return $this->secretEnv;
  }
}


class_alias(Secret::class, 'Google_Service_CloudBuild_Secret');
