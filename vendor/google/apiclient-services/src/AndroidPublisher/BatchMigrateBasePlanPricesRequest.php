<?php


namespace Google\Service\AndroidPublisher;

class BatchMigrateBasePlanPricesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = MigrateBasePlanPricesRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(BatchMigrateBasePlanPricesRequest::class, 'Google_Service_AndroidPublisher_BatchMigrateBasePlanPricesRequest');
