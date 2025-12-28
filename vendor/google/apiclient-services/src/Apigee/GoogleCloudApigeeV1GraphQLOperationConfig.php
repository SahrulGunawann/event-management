<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GraphQLOperationConfig extends \Google\Collection
{
  protected $collection_key = 'operations';
  
  public $apiSource;
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  protected $operationsType = GoogleCloudApigeeV1GraphQLOperation::class;
  protected $operationsDataType = 'array';
  protected $quotaType = GoogleCloudApigeeV1Quota::class;
  protected $quotaDataType = '';

  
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
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
  
  public function setQuota(GoogleCloudApigeeV1Quota $quota)
  {
    $this->quota = $quota;
  }
  
  public function getQuota()
  {
    return $this->quota;
  }
}


class_alias(GoogleCloudApigeeV1GraphQLOperationConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GraphQLOperationConfig');
