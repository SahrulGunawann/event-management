<?php


namespace Google\Service\AndroidPublisher;

class InappproductsBatchUpdateRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = InappproductsUpdateRequest::class;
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


class_alias(InappproductsBatchUpdateRequest::class, 'Google_Service_AndroidPublisher_InappproductsBatchUpdateRequest');
