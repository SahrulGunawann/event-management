<?php


namespace Google\Service\AndroidPublisher;

class BatchDeleteOneTimeProductsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = DeleteOneTimeProductRequest::class;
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


class_alias(BatchDeleteOneTimeProductsRequest::class, 'Google_Service_AndroidPublisher_BatchDeleteOneTimeProductsRequest');
