<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Operation extends \Google\Collection
{
  protected $collection_key = 'methods';
  
  public $methods;
  
  public $resource;

  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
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


class_alias(GoogleCloudApigeeV1Operation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Operation');
