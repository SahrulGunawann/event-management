<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1LlmOperation extends \Google\Collection
{
  protected $collection_key = 'methods';
  
  public $methods;
  
  public $model;
  
  public $resource;

  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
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


class_alias(GoogleCloudApigeeV1LlmOperation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1LlmOperation');
