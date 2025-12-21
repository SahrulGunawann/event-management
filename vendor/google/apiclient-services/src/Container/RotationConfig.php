<?php


namespace Google\Service\Container;

class RotationConfig extends \Google\Model
{
  
  public $enabled;
  
  public $rotationInterval;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setRotationInterval($rotationInterval)
  {
    $this->rotationInterval = $rotationInterval;
  }
  
  public function getRotationInterval()
  {
    return $this->rotationInterval;
  }
}


class_alias(RotationConfig::class, 'Google_Service_Container_RotationConfig');
