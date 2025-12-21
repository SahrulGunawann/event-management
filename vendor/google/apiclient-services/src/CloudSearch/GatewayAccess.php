<?php


namespace Google\Service\CloudSearch;

class GatewayAccess extends \Google\Model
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


class_alias(GatewayAccess::class, 'Google_Service_CloudSearch_GatewayAccess');
