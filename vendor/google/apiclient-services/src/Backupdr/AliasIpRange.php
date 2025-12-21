<?php


namespace Google\Service\Backupdr;

class AliasIpRange extends \Google\Model
{
  
  public $ipCidrRange;
  
  public $subnetworkRangeName;

  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setSubnetworkRangeName($subnetworkRangeName)
  {
    $this->subnetworkRangeName = $subnetworkRangeName;
  }
  
  public function getSubnetworkRangeName()
  {
    return $this->subnetworkRangeName;
  }
}


class_alias(AliasIpRange::class, 'Google_Service_Backupdr_AliasIpRange');
