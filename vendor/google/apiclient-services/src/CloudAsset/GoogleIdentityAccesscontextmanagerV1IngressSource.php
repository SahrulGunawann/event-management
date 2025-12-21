<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1IngressSource extends \Google\Model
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


class_alias(GoogleIdentityAccesscontextmanagerV1IngressSource::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1IngressSource');
