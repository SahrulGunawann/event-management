<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1LlmOperationConfig extends \Google\Collection
{
  protected $collection_key = 'llmOperations';
  
  public $apiSource;
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  protected $llmOperationsType = GoogleCloudApigeeV1LlmOperation::class;
  protected $llmOperationsDataType = 'array';
  protected $llmTokenQuotaType = GoogleCloudApigeeV1LlmTokenQuota::class;
  protected $llmTokenQuotaDataType = '';

  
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
  
  public function setLlmOperations($llmOperations)
  {
    $this->llmOperations = $llmOperations;
  }
  
  public function getLlmOperations()
  {
    return $this->llmOperations;
  }
  
  public function setLlmTokenQuota(GoogleCloudApigeeV1LlmTokenQuota $llmTokenQuota)
  {
    $this->llmTokenQuota = $llmTokenQuota;
  }
  
  public function getLlmTokenQuota()
  {
    return $this->llmTokenQuota;
  }
}


class_alias(GoogleCloudApigeeV1LlmOperationConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1LlmOperationConfig');
