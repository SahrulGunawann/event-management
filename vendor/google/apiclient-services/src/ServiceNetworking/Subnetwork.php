<?php


namespace Google\Service\ServiceNetworking;

class Subnetwork extends \Google\Collection
{
  protected $collection_key = 'secondaryIpRanges';
  
  public $ipCidrRange;
  
  public $name;
  
  public $network;
  
  public $outsideAllocation;
  
  public $region;
  protected $secondaryIpRangesType = SecondaryIpRange::class;
  protected $secondaryIpRangesDataType = 'array';

  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setOutsideAllocation($outsideAllocation)
  {
    $this->outsideAllocation = $outsideAllocation;
  }
  
  public function getOutsideAllocation()
  {
    return $this->outsideAllocation;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSecondaryIpRanges($secondaryIpRanges)
  {
    $this->secondaryIpRanges = $secondaryIpRanges;
  }
  
  public function getSecondaryIpRanges()
  {
    return $this->secondaryIpRanges;
  }
}


class_alias(Subnetwork::class, 'Google_Service_ServiceNetworking_Subnetwork');
