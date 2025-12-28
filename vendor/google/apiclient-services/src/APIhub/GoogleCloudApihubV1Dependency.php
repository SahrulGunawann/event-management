<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Dependency extends \Google\Model
{
  
  public const DISCOVERY_MODE_DISCOVERY_MODE_UNSPECIFIED = 'DISCOVERY_MODE_UNSPECIFIED';
  
  public const DISCOVERY_MODE_MANUAL = 'MANUAL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROPOSED = 'PROPOSED';
  
  public const STATE_VALIDATED = 'VALIDATED';
  protected $attributesType = GoogleCloudApihubV1AttributeValues::class;
  protected $attributesDataType = 'map';
  protected $consumerType = GoogleCloudApihubV1DependencyEntityReference::class;
  protected $consumerDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $discoveryMode;
  protected $errorDetailType = GoogleCloudApihubV1DependencyErrorDetail::class;
  protected $errorDetailDataType = '';
  
  public $name;
  
  public $state;
  protected $supplierType = GoogleCloudApihubV1DependencyEntityReference::class;
  protected $supplierDataType = '';
  
  public $updateTime;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setConsumer(GoogleCloudApihubV1DependencyEntityReference $consumer)
  {
    $this->consumer = $consumer;
  }
  
  public function getConsumer()
  {
    return $this->consumer;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiscoveryMode($discoveryMode)
  {
    $this->discoveryMode = $discoveryMode;
  }
  
  public function getDiscoveryMode()
  {
    return $this->discoveryMode;
  }
  
  public function setErrorDetail(GoogleCloudApihubV1DependencyErrorDetail $errorDetail)
  {
    $this->errorDetail = $errorDetail;
  }
  
  public function getErrorDetail()
  {
    return $this->errorDetail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSupplier(GoogleCloudApihubV1DependencyEntityReference $supplier)
  {
    $this->supplier = $supplier;
  }
  
  public function getSupplier()
  {
    return $this->supplier;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudApihubV1Dependency::class, 'Google_Service_APIhub_GoogleCloudApihubV1Dependency');
