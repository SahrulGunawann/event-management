<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateSubscriptionOfferStatesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateSubscriptionOfferStateRequest::class;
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


class_alias(BatchUpdateSubscriptionOfferStatesRequest::class, 'Google_Service_AndroidPublisher_BatchUpdateSubscriptionOfferStatesRequest');
