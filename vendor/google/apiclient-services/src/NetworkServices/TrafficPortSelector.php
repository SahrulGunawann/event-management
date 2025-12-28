<?php


namespace Google\Service\NetworkServices;

class TrafficPortSelector extends \Google\Collection
{
  protected $collection_key = 'ports';
  
  public $ports;

  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
}


class_alias(TrafficPortSelector::class, 'Google_Service_NetworkServices_TrafficPortSelector');
