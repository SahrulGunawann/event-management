<?php


namespace Google\Service\Directory;

class BatchCreatePrintersRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreatePrinterRequest::class;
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


class_alias(BatchCreatePrintersRequest::class, 'Google_Service_Directory_BatchCreatePrintersRequest');
