<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateSubscriptionsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateSubscriptionRequest::class;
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


class_alias(BatchUpdateSubscriptionsRequest::class, 'Google_Service_AndroidPublisher_BatchUpdateSubscriptionsRequest');
