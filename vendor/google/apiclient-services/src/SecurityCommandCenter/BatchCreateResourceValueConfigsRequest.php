<?php


namespace Google\Service\SecurityCommandCenter;

class BatchCreateResourceValueConfigsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreateResourceValueConfigRequest::class;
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


class_alias(BatchCreateResourceValueConfigsRequest::class, 'Google_Service_SecurityCommandCenter_BatchCreateResourceValueConfigsRequest');
