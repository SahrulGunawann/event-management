<?php


namespace Google\Service\Container;

class SecretManagerConfig extends \Google\Model
{
  
  public $enabled;
  protected $rotationConfigType = RotationConfig::class;
  protected $rotationConfigDataType = '';

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setRotationConfig(RotationConfig $rotationConfig)
  {
    $this->rotationConfig = $rotationConfig;
  }
  
  public function getRotationConfig()
  {
    return $this->rotationConfig;
  }
}


class_alias(SecretManagerConfig::class, 'Google_Service_Container_SecretManagerConfig');
