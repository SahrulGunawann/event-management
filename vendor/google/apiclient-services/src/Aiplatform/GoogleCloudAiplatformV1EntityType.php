<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EntityType extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  protected $monitoringConfigType = GoogleCloudAiplatformV1FeaturestoreMonitoringConfig::class;
  protected $monitoringConfigDataType = '';
  
  public $name;
  
  public $offlineStorageTtlDays;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $updateTime;

  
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
  
  public function setMonitoringConfig(GoogleCloudAiplatformV1FeaturestoreMonitoringConfig $monitoringConfig)
  {
    $this->monitoringConfig = $monitoringConfig;
  }
  
  public function getMonitoringConfig()
  {
    return $this->monitoringConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOfflineStorageTtlDays($offlineStorageTtlDays)
  {
    $this->offlineStorageTtlDays = $offlineStorageTtlDays;
  }
  
  public function getOfflineStorageTtlDays()
  {
    return $this->offlineStorageTtlDays;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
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


class_alias(GoogleCloudAiplatformV1EntityType::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EntityType');
