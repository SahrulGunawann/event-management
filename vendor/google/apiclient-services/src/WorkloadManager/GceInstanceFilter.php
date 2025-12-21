<?php


namespace Google\Service\WorkloadManager;

class GceInstanceFilter extends \Google\Collection
{
  protected $collection_key = 'serviceAccounts';
  
  public $serviceAccounts;

  
  public function setServiceAccounts($serviceAccounts)
  {
    $this->serviceAccounts = $serviceAccounts;
  }
  
  public function getServiceAccounts()
  {
    return $this->serviceAccounts;
  }
}


class_alias(GceInstanceFilter::class, 'Google_Service_WorkloadManager_GceInstanceFilter');
