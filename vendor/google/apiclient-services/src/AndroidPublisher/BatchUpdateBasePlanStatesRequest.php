<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateBasePlanStatesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateBasePlanStateRequest::class;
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


class_alias(BatchUpdateBasePlanStatesRequest::class, 'Google_Service_AndroidPublisher_BatchUpdateBasePlanStatesRequest');
