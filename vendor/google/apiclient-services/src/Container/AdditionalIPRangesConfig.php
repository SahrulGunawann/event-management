<?php


namespace Google\Service\Container;

class AdditionalIPRangesConfig extends \Google\Collection
{
  protected $collection_key = 'podIpv4RangeNames';
  
  public $podIpv4RangeNames;
  
  public $subnetwork;

  
  public function setPodIpv4RangeNames($podIpv4RangeNames)
  {
    $this->podIpv4RangeNames = $podIpv4RangeNames;
  }
  
  public function getPodIpv4RangeNames()
  {
    return $this->podIpv4RangeNames;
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


class_alias(AdditionalIPRangesConfig::class, 'Google_Service_Container_AdditionalIPRangesConfig');
