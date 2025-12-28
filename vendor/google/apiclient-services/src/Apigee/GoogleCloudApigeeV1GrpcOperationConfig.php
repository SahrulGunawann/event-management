<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GrpcOperationConfig extends \Google\Collection
{
  protected $collection_key = 'methods';
  
  public $apiSource;
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  
  public $methods;
  protected $quotaType = GoogleCloudApigeeV1Quota::class;
  protected $quotaDataType = '';
  
  public $service;

  
  public function setApiSource($apiSource)
  {
    $this->apiSource = $apiSource;
  }
  
  public function getApiSource()
  {
    return $this->apiSource;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
  
  public function setQuota(GoogleCloudApigeeV1Quota $quota)
  {
    $this->quota = $quota;
  }
  
  public function getQuota()
  {
    return $this->quota;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleCloudApigeeV1GrpcOperationConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GrpcOperationConfig');
