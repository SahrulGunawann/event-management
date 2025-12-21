<?php


namespace Google\Service\Container;

class UsableSubnetwork extends \Google\Collection
{
  protected $collection_key = 'secondaryIpRanges';
  
  public $ipCidrRange;
  
  public $network;
  protected $secondaryIpRangesType = UsableSubnetworkSecondaryRange::class;
  protected $secondaryIpRangesDataType = 'array';
  
  public $statusMessage;
  
  public $subnetwork;

  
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
  
  public function setSecondaryIpRanges($secondaryIpRanges)
  {
    $this->secondaryIpRanges = $secondaryIpRanges;
  }
  
  public function getSecondaryIpRanges()
  {
    return $this->secondaryIpRanges;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
}


class_alias(UsableSubnetwork::class, 'Google_Service_Container_UsableSubnetwork');
