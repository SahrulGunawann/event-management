<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdatePurchaseOptionStatesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdatePurchaseOptionStateRequest::class;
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


class_alias(BatchUpdatePurchaseOptionStatesRequest::class, 'Google_Service_AndroidPublisher_BatchUpdatePurchaseOptionStatesRequest');
