<?php


namespace Google\Service\CloudRun;

class Volume extends \Google\Model
{
  protected $configMapType = ConfigMapVolumeSource::class;
  protected $configMapDataType = '';
  
  public $name;
  protected $secretType = SecretVolumeSource::class;
  protected $secretDataType = '';

  
  public function setConfigMap(ConfigMapVolumeSource $configMap)
  {
    $this->configMap = $configMap;
  }
  
  public function getConfigMap()
  {
    return $this->configMap;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecret(SecretVolumeSource $secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(Volume::class, 'Google_Service_CloudRun_Volume');
