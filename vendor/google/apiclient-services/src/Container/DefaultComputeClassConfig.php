<?php


namespace Google\Service\Container;

class DefaultComputeClassConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(DefaultComputeClassConfig::class, 'Google_Service_Container_DefaultComputeClassConfig');
