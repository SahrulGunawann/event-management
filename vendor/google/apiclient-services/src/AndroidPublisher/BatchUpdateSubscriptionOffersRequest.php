<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateSubscriptionOffersRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateSubscriptionOfferRequest::class;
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


class_alias(BatchUpdateSubscriptionOffersRequest::class, 'Google_Service_AndroidPublisher_BatchUpdateSubscriptionOffersRequest');
