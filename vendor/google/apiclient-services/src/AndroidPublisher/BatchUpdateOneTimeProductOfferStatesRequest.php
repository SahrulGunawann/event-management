<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateOneTimeProductOfferStatesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateOneTimeProductOfferStateRequest::class;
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


class_alias(BatchUpdateOneTimeProductOfferStatesRequest::class, 'Google_Service_AndroidPublisher_BatchUpdateOneTimeProductOfferStatesRequest');
