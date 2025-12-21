<?php


namespace Google\Service\Compute;

class SubnetworksScopedList extends \Google\Collection
{
  protected $collection_key = 'subnetworks';
  protected $subnetworksType = Subnetwork::class;
  protected $subnetworksDataType = 'array';
  protected $warningType = SubnetworksScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setSubnetworks($subnetworks)
  {
    $this->subnetworks = $subnetworks;
  }
  
  public function getSubnetworks()
  {
    return $this->subnetworks;
  }
  
  public function setWarning(SubnetworksScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(SubnetworksScopedList::class, 'Google_Service_Compute_SubnetworksScopedList');
