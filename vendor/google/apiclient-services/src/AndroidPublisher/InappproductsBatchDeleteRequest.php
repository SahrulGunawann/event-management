<?php


namespace Google\Service\AndroidPublisher;

class InappproductsBatchDeleteRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = InappproductsDeleteRequest::class;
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


class_alias(InappproductsBatchDeleteRequest::class, 'Google_Service_AndroidPublisher_InappproductsBatchDeleteRequest');
