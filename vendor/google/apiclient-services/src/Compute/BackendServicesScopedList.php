<?php


namespace Google\Service\Compute;

class BackendServicesScopedList extends \Google\Collection
{
  protected $collection_key = 'backendServices';
  protected $backendServicesType = BackendService::class;
  protected $backendServicesDataType = 'array';
  protected $warningType = BackendServicesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setBackendServices($backendServices)
  {
    $this->backendServices = $backendServices;
  }
  
  public function getBackendServices()
  {
    return $this->backendServices;
  }
  
  public function setWarning(BackendServicesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(BackendServicesScopedList::class, 'Google_Service_Compute_BackendServicesScopedList');
