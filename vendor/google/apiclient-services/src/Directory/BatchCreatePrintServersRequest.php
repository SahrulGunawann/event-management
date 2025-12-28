<?php


namespace Google\Service\Directory;

class BatchCreatePrintServersRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreatePrintServerRequest::class;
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


class_alias(BatchCreatePrintServersRequest::class, 'Google_Service_Directory_BatchCreatePrintServersRequest');
