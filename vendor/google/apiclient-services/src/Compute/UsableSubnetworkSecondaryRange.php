<?php


namespace Google\Service\Compute;

class UsableSubnetworkSecondaryRange extends \Google\Model
{
  
  public $ipCidrRange;
  
  public $rangeName;

  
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
}


class_alias(UsableSubnetworkSecondaryRange::class, 'Google_Service_Compute_UsableSubnetworkSecondaryRange');
