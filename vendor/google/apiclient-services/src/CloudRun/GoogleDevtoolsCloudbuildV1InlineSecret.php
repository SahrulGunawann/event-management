<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1InlineSecret extends \Google\Model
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


class_alias(GoogleDevtoolsCloudbuildV1InlineSecret::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1InlineSecret');
