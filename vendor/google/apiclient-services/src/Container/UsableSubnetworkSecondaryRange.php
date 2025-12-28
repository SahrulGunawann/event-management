<?php


namespace Google\Service\Container;

class UsableSubnetworkSecondaryRange extends \Google\Model
{
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_UNUSED = 'UNUSED';
  
  public const STATUS_IN_USE_SERVICE = 'IN_USE_SERVICE';
  
  public const STATUS_IN_USE_SHAREABLE_POD = 'IN_USE_SHAREABLE_POD';
  
  public const STATUS_IN_USE_MANAGED_POD = 'IN_USE_MANAGED_POD';
  
  public $ipCidrRange;
  
  public $rangeName;
  
  public $status;

  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setRangeName($rangeName)
  {
    $this->rangeName = $rangeName;
  }
  
  public function getRangeName()
  {
    return $this->rangeName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(UsableSubnetworkSecondaryRange::class, 'Google_Service_Container_UsableSubnetworkSecondaryRange');
