<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateOneTimeProductOffersRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateOneTimeProductOfferRequest::class;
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


class_alias(BatchUpdateOneTimeProductOffersRequest::class, 'Google_Service_AndroidPublisher_BatchUpdateOneTimeProductOffersRequest');
