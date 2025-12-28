<?php


namespace Google\Service\CloudBuild;

class InlineSecret extends \Google\Model
{
  
  public $envMap;
  
  public $kmsKeyName;

  
  public function setEnvMap($envMap)
  {
    $this->envMap = $envMap;
  }
  
  public function getEnvMap()
  {
    return $this->envMap;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(InlineSecret::class, 'Google_Service_CloudBuild_InlineSecret');
