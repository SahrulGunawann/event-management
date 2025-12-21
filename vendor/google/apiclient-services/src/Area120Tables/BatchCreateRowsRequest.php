<?php


namespace Google\Service\Area120Tables;

class BatchCreateRowsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreateRowRequest::class;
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


class_alias(BatchCreateRowsRequest::class, 'Google_Service_Area120Tables_BatchCreateRowsRequest');
