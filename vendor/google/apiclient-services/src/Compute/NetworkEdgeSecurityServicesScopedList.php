<?php


namespace Google\Service\Compute;

class NetworkEdgeSecurityServicesScopedList extends \Google\Collection
{
  protected $collection_key = 'networkEdgeSecurityServices';
  protected $networkEdgeSecurityServicesType = NetworkEdgeSecurityService::class;
  protected $networkEdgeSecurityServicesDataType = 'array';
  protected $warningType = NetworkEdgeSecurityServicesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setNetworkEdgeSecurityServices($networkEdgeSecurityServices)
  {
    $this->networkEdgeSecurityServices = $networkEdgeSecurityServices;
  }
  
  public function getNetworkEdgeSecurityServices()
  {
    return $this->networkEdgeSecurityServices;
  }
  
  public function setWarning(NetworkEdgeSecurityServicesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(NetworkEdgeSecurityServicesScopedList::class, 'Google_Service_Compute_NetworkEdgeSecurityServicesScopedList');
