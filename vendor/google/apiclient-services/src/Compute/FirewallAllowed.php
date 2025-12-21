<?php


namespace Google\Service\Compute;

class FirewallAllowed extends \Google\Collection
{
  protected $collection_key = 'ports';
  protected $internal_gapi_mappings = [
        "iPProtocol" => "IPProtocol",
  ];
  
  public $iPProtocol;
  
  public $ports;

  
  public function setIPProtocol($iPProtocol)
  {
    $this->iPProtocol = $iPProtocol;
  }
  
  public function getIPProtocol()
  {
    return $this->iPProtocol;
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


class_alias(FirewallAllowed::class, 'Google_Service_Compute_FirewallAllowed');
