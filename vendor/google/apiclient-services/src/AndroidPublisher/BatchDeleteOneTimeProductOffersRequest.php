<?php


namespace Google\Service\AndroidPublisher;

class BatchDeleteOneTimeProductOffersRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = DeleteOneTimeProductOfferRequest::class;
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


class_alias(BatchDeleteOneTimeProductOffersRequest::class, 'Google_Service_AndroidPublisher_BatchDeleteOneTimeProductOffersRequest');
