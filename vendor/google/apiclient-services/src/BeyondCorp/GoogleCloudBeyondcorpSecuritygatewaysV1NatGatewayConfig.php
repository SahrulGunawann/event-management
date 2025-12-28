<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1NatGatewayConfig extends \Google\Collection
{
  protected $collection_key = 'natIps';
  
  public $natIps;

  
  public function setNatIps($natIps)
  {
    $this->natIps = $natIps;
  }
  
  public function getNatIps()
  {
    return $this->natIps;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1NatGatewayConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1NatGatewayConfig');
