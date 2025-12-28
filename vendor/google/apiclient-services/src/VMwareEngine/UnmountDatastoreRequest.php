<?php


namespace Google\Service\VMwareEngine;

class UnmountDatastoreRequest extends \Google\Model
{
  
  public $datastore;
  
  public $requestId;

  
  public function setDatastore($datastore)
  {
    $this->datastore = $datastore;
  }
  
  public function getDatastore()
  {
    return $this->datastore;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(UnmountDatastoreRequest::class, 'Google_Service_VMwareEngine_UnmountDatastoreRequest');
