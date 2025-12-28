<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Feature extends \Google\Collection
{
  
  public const VALUE_TYPE_VALUE_TYPE_UNSPECIFIED = 'VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_BOOL = 'BOOL';
  
  public const VALUE_TYPE_BOOL_ARRAY = 'BOOL_ARRAY';
  
  public const VALUE_TYPE_DOUBLE = 'DOUBLE';
  
  public const VALUE_TYPE_DOUBLE_ARRAY = 'DOUBLE_ARRAY';
  
  public const VALUE_TYPE_INT64 = 'INT64';
  
  public const VALUE_TYPE_INT64_ARRAY = 'INT64_ARRAY';
  
  public const VALUE_TYPE_STRING = 'STRING';
  
  public const VALUE_TYPE_STRING_ARRAY = 'STRING_ARRAY';
  
  public const VALUE_TYPE_BYTES = 'BYTES';
  
  public const VALUE_TYPE_STRUCT = 'STRUCT';
  protected $collection_key = 'monitoringStatsAnomalies';
  
  public $createTime;
  
  public $description;
  
  public $disableMonitoring;
  
  public $etag;
  
  public $labels;
  protected $monitoringStatsAnomaliesType = GoogleCloudAiplatformV1FeatureMonitoringStatsAnomaly::class;
  protected $monitoringStatsAnomaliesDataType = 'array';
  
  public $name;
  
  public $pointOfContact;
  
  public $updateTime;
  
  public $valueType;
  
  public $versionColumnName;

  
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
  
  public function setDisableMonitoring($disableMonitoring)
  {
    $this->disableMonitoring = $disableMonitoring;
  }
  
  public function getDisableMonitoring()
  {
    return $this->disableMonitoring;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMonitoringStatsAnomalies($monitoringStatsAnomalies)
  {
    $this->monitoringStatsAnomalies = $monitoringStatsAnomalies;
  }
  
  public function getMonitoringStatsAnomalies()
  {
    return $this->monitoringStatsAnomalies;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPointOfContact($pointOfContact)
  {
    $this->pointOfContact = $pointOfContact;
  }
  
  public function getPointOfContact()
  {
    return $this->pointOfContact;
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
  
  public function setVersionColumnName($versionColumnName)
  {
    $this->versionColumnName = $versionColumnName;
  }
  
  public function getVersionColumnName()
  {
    return $this->versionColumnName;
  }
}


class_alias(GoogleCloudAiplatformV1Feature::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Feature');
