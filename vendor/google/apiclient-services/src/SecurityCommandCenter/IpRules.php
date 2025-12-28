<?php


namespace Google\Service\SecurityCommandCenter;

class IpRules extends \Google\Collection
{
  
  public const DIRECTION_DIRECTION_UNSPECIFIED = 'DIRECTION_UNSPECIFIED';
  
  public const DIRECTION_INGRESS = 'INGRESS';
  
  public const DIRECTION_EGRESS = 'EGRESS';
  protected $collection_key = 'sourceIpRanges';
  protected $allowedType = Allowed::class;
  protected $allowedDataType = '';
  protected $deniedType = Denied::class;
  protected $deniedDataType = '';
  
  public $destinationIpRanges;
  
  public $direction;
  
  public $exposedServices;
  
  public $sourceIpRanges;

  
  public function setAllowed(Allowed $allowed)
  {
    $this->allowed = $allowed;
  }
  
  public function getAllowed()
  {
    return $this->allowed;
  }
  
  public function setDenied(Denied $denied)
  {
    $this->denied = $denied;
  }
  
  public function getDenied()
  {
    return $this->denied;
  }
  
  public function setDestinationIpRanges($destinationIpRanges)
  {
    $this->destinationIpRanges = $destinationIpRanges;
  }
  
  public function getDestinationIpRanges()
  {
    return $this->destinationIpRanges;
  }
  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setExposedServices($exposedServices)
  {
    $this->exposedServices = $exposedServices;
  }
  
  public function getExposedServices()
  {
    return $this->exposedServices;
  }
  
  public function setSourceIpRanges($sourceIpRanges)
  {
    $this->sourceIpRanges = $sourceIpRanges;
  }
  
  public function getSourceIpRanges()
  {
    return $this->sourceIpRanges;
  }
}


class_alias(IpRules::class, 'Google_Service_SecurityCommandCenter_IpRules');
