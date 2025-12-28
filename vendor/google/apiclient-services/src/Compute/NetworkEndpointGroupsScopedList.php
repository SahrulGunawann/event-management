<?php


namespace Google\Service\Compute;

class NetworkEndpointGroupsScopedList extends \Google\Collection
{
  protected $collection_key = 'networkEndpointGroups';
  protected $networkEndpointGroupsType = NetworkEndpointGroup::class;
  protected $networkEndpointGroupsDataType = 'array';
  protected $warningType = NetworkEndpointGroupsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setNetworkEndpointGroups($networkEndpointGroups)
  {
    $this->networkEndpointGroups = $networkEndpointGroups;
  }
  
  public function getNetworkEndpointGroups()
  {
    return $this->networkEndpointGroups;
  }
  
  public function setWarning(NetworkEndpointGroupsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(NetworkEndpointGroupsScopedList::class, 'Google_Service_Compute_NetworkEndpointGroupsScopedList');
