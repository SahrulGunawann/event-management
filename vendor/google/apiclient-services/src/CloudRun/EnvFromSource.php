<?php


namespace Google\Service\CloudRun;

class EnvFromSource extends \Google\Model
{
  protected $configMapRefType = ConfigMapEnvSource::class;
  protected $configMapRefDataType = '';
  
  public $prefix;
  protected $secretRefType = SecretEnvSource::class;
  protected $secretRefDataType = '';

  
  public function setConfigMapRef(ConfigMapEnvSource $configMapRef)
  {
    $this->configMapRef = $configMapRef;
  }
  
  public function getConfigMapRef()
  {
    return $this->configMapRef;
  }
  
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  
  public function getPrefix()
  {
    return $this->prefix;
  }
  
  public function setSecretRef(SecretEnvSource $secretRef)
  {
    $this->secretRef = $secretRef;
  }
  
  public function getSecretRef()
  {
    return $this->secretRef;
  }
}


class_alias(EnvFromSource::class, 'Google_Service_CloudRun_EnvFromSource');
