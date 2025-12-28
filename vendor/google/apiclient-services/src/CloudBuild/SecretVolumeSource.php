<?php


namespace Google\Service\CloudBuild;

class SecretVolumeSource extends \Google\Model
{
  
  public $secretName;
  
  public $secretVersion;

  
  public function setSecretName($secretName)
  {
    $this->secretName = $secretName;
  }
  
  public function getSecretName()
  {
    return $this->secretName;
  }
  
  public function setSecretVersion($secretVersion)
  {
    $this->secretVersion = $secretVersion;
  }
  
  public function getSecretVersion()
  {
    return $this->secretVersion;
  }
}


class_alias(SecretVolumeSource::class, 'Google_Service_CloudBuild_SecretVolumeSource');
