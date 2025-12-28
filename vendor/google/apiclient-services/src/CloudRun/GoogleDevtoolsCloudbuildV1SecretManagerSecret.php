<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1SecretManagerSecret extends \Google\Model
{
  
  public $env;
  
  public $versionName;

  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setVersionName($versionName)
  {
    $this->versionName = $versionName;
  }
  
  public function getVersionName()
  {
    return $this->versionName;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1SecretManagerSecret::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1SecretManagerSecret');
