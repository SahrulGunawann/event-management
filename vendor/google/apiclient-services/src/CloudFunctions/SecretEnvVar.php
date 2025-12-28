<?php


namespace Google\Service\CloudFunctions;

class SecretEnvVar extends \Google\Model
{
  
  public $key;
  
  public $projectId;
  
  public $secret;
  
  public $version;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SecretEnvVar::class, 'Google_Service_CloudFunctions_SecretEnvVar');
