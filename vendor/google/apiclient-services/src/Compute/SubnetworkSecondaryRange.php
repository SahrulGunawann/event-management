<?php


namespace Google\Service\Compute;

class SubnetworkSecondaryRange extends \Google\Model
{
  
  public $ipCidrRange;
  
  public $rangeName;
  
  public $reservedInternalRange;

  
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
  
  public function setReservedInternalRange($reservedInternalRange)
  {
    $this->reservedInternalRange = $reservedInternalRange;
  }
  
  public function getReservedInternalRange()
  {
    return $this->reservedInternalRange;
  }
}


class_alias(SubnetworkSecondaryRange::class, 'Google_Service_Compute_SubnetworkSecondaryRange');
