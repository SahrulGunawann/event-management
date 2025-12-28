<?php


namespace Google\Service\AndroidPublisher;

class BatchGetOneTimeProductOffersRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GetOneTimeProductOfferRequest::class;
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


class_alias(BatchGetOneTimeProductOffersRequest::class, 'Google_Service_AndroidPublisher_BatchGetOneTimeProductOffersRequest');
