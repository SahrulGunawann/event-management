<?php


namespace Google\Service\Compute;

class RouterNatSubnetworkToNat extends \Google\Collection
{
  protected $collection_key = 'sourceIpRangesToNat';
  
  public $name;
  
  public $secondaryIpRangeNames;
  
  public $sourceIpRangesToNat;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecondaryIpRangeNames($secondaryIpRangeNames)
  {
    $this->secondaryIpRangeNames = $secondaryIpRangeNames;
  }
  
  public function getSecondaryIpRangeNames()
  {
    return $this->secondaryIpRangeNames;
  }
  
  public function setSourceIpRangesToNat($sourceIpRangesToNat)
  {
    $this->sourceIpRangesToNat = $sourceIpRangesToNat;
  }
  
  public function getSourceIpRangesToNat()
  {
    return $this->sourceIpRangesToNat;
  }
}


class_alias(RouterNatSubnetworkToNat::class, 'Google_Service_Compute_RouterNatSubnetworkToNat');
