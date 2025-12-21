<?php


namespace Google\Service\Keep;

class BatchCreatePermissionsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreatePermissionRequest::class;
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


class_alias(BatchCreatePermissionsRequest::class, 'Google_Service_Keep_BatchCreatePermissionsRequest');
