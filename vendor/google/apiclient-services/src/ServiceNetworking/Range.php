<?php


namespace Google\Service\ServiceNetworking;

class Range extends \Google\Model
{
  
  public $ipCidrRange;
  
  public $network;

  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
}


class_alias(Range::class, 'Google_Service_ServiceNetworking_Range');
