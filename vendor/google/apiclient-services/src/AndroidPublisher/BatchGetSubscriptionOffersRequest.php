<?php


namespace Google\Service\AndroidPublisher;

class BatchGetSubscriptionOffersRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GetSubscriptionOfferRequest::class;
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


class_alias(BatchGetSubscriptionOffersRequest::class, 'Google_Service_AndroidPublisher_BatchGetSubscriptionOffersRequest');
