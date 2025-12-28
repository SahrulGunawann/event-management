<?php


namespace Google\Service\GKEOnPrem;

class VmwareMetalLbConfig extends \Google\Collection
{
  protected $collection_key = 'addressPools';
  protected $addressPoolsType = VmwareAddressPool::class;
  protected $addressPoolsDataType = 'array';

  
  public function setAddressPools($addressPools)
  {
    $this->addressPools = $addressPools;
  }
  
  public function getAddressPools()
  {
    return $this->addressPools;
  }
}


class_alias(VmwareMetalLbConfig::class, 'Google_Service_GKEOnPrem_VmwareMetalLbConfig');
