<?php


namespace Google\Service\Area120Tables;

class BatchUpdateRowsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateRowRequest::class;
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


class_alias(BatchUpdateRowsRequest::class, 'Google_Service_Area120Tables_BatchUpdateRowsRequest');
