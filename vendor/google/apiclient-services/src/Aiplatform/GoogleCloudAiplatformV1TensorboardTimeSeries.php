<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TensorboardTimeSeries extends \Google\Model
{
  
  public const VALUE_TYPE_VALUE_TYPE_UNSPECIFIED = 'VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_SCALAR = 'SCALAR';
  
  public const VALUE_TYPE_TENSOR = 'TENSOR';
  
  public const VALUE_TYPE_BLOB_SEQUENCE = 'BLOB_SEQUENCE';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $etag;
  protected $metadataType = GoogleCloudAiplatformV1TensorboardTimeSeriesMetadata::class;
  protected $metadataDataType = '';
  
  public $name;
  
  public $pluginData;
  
  public $pluginName;
  
  public $updateTime;
  
  public $valueType;

  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setMetadata(GoogleCloudAiplatformV1TensorboardTimeSeriesMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPluginData($pluginData)
  {
    $this->pluginData = $pluginData;
  }
  
  public function getPluginData()
  {
    return $this->pluginData;
  }
  
  public function setPluginName($pluginName)
  {
    $this->pluginName = $pluginName;
  }
  
  public function getPluginName()
  {
    return $this->pluginName;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(GoogleCloudAiplatformV1TensorboardTimeSeries::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TensorboardTimeSeries');
