<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TestDatastoreResponse extends \Google\Model
{
  
  public $error;
  
  public $state;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudApigeeV1TestDatastoreResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TestDatastoreResponse');
