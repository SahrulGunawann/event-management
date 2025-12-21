<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateOneTimeProductsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateOneTimeProductRequest::class;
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


class_alias(BatchUpdateOneTimeProductsRequest::class, 'Google_Service_AndroidPublisher_BatchUpdateOneTimeProductsRequest');
