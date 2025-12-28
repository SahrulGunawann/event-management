<?php


namespace Google\Service\WorkloadManager;

class ScannedResource extends \Google\Model
{
  
  public $resource;
  
  public $type;

  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ScannedResource::class, 'Google_Service_WorkloadManager_ScannedResource');
