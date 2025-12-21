<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1EndpointMatcher extends \Google\Collection
{
  protected $collection_key = 'ports';
  
  public $hostname;
  
  public $ports;

  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1EndpointMatcher::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1EndpointMatcher');
