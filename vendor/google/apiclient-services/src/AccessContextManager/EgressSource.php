<?php


namespace Google\Service\AccessContextManager;

class EgressSource extends \Google\Model
{
  
  public $accessLevel;
  
  public $resource;

  
  public function setAccessLevel($accessLevel)
  {
    $this->accessLevel = $accessLevel;
  }
  
  public function getAccessLevel()
  {
    return $this->accessLevel;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(EgressSource::class, 'Google_Service_AccessContextManager_EgressSource');
