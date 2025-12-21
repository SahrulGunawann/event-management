<?php


namespace Google\Service\ServiceUsage;

class BatchEnableServicesRequest extends \Google\Collection
{
  protected $collection_key = 'serviceIds';
  
  public $serviceIds;

  
  public function setServiceIds($serviceIds)
  {
    $this->serviceIds = $serviceIds;
  }
  
  public function getServiceIds()
  {
    return $this->serviceIds;
  }
}


class_alias(BatchEnableServicesRequest::class, 'Google_Service_ServiceUsage_BatchEnableServicesRequest');
