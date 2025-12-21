<?php


namespace Google\Service\CloudWorkstations;

class GatewayConfig extends \Google\Model
{
  
  public $http2Enabled;

  
  public function setHttp2Enabled($http2Enabled)
  {
    $this->http2Enabled = $http2Enabled;
  }
  
  public function getHttp2Enabled()
  {
    return $this->http2Enabled;
  }
}


class_alias(GatewayConfig::class, 'Google_Service_CloudWorkstations_GatewayConfig');
