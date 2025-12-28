<?php


namespace Google\Service\CloudRun;

class EnvVarSource extends \Google\Model
{
  protected $configMapKeyRefType = ConfigMapKeySelector::class;
  protected $configMapKeyRefDataType = '';
  protected $secretKeyRefType = SecretKeySelector::class;
  protected $secretKeyRefDataType = '';

  
  public function setConfigMapKeyRef(ConfigMapKeySelector $configMapKeyRef)
  {
    $this->configMapKeyRef = $configMapKeyRef;
  }
  
  public function getConfigMapKeyRef()
  {
    return $this->configMapKeyRef;
  }
  
  public function setSecretKeyRef(SecretKeySelector $secretKeyRef)
  {
    $this->secretKeyRef = $secretKeyRef;
  }
  
  public function getSecretKeyRef()
  {
    return $this->secretKeyRef;
  }
}


class_alias(EnvVarSource::class, 'Google_Service_CloudRun_EnvVarSource');
