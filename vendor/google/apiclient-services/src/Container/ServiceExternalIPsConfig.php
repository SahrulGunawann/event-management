<?php


namespace Google\Service\Container;

class ServiceExternalIPsConfig extends \Google\Model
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


class_alias(ServiceExternalIPsConfig::class, 'Google_Service_Container_ServiceExternalIPsConfig');
