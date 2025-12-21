<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchPredictionJobInstanceConfig extends \Google\Collection
{
  protected $collection_key = 'includedFields';
  
  public $excludedFields;
  
  public $includedFields;
  
  public $instanceType;
  
  public $keyField;

  
  public function setExcludedFields($excludedFields)
  {
    $this->excludedFields = $excludedFields;
  }
  
  public function getExcludedFields()
  {
    return $this->excludedFields;
  }
  
  public function setIncludedFields($includedFields)
  {
    $this->includedFields = $includedFields;
  }
  
  public function getIncludedFields()
  {
    return $this->includedFields;
  }
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setKeyField($keyField)
  {
    $this->keyField = $keyField;
  }
  
  public function getKeyField()
  {
    return $this->keyField;
  }
}


class_alias(GoogleCloudAiplatformV1BatchPredictionJobInstanceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchPredictionJobInstanceConfig');
