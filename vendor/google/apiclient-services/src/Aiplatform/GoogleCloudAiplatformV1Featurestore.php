<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Featurestore extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STABLE = 'STABLE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $createTime;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $onlineServingConfigType = GoogleCloudAiplatformV1FeaturestoreOnlineServingConfig::class;
  protected $onlineServingConfigDataType = '';
  
  public $onlineStorageTtlDays;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnlineServingConfig(GoogleCloudAiplatformV1FeaturestoreOnlineServingConfig $onlineServingConfig)
  {
    $this->onlineServingConfig = $onlineServingConfig;
  }
  
  public function getOnlineServingConfig()
  {
    return $this->onlineServingConfig;
  }
  
  public function setOnlineStorageTtlDays($onlineStorageTtlDays)
  {
    $this->onlineStorageTtlDays = $onlineStorageTtlDays;
  }
  
  public function getOnlineStorageTtlDays()
  {
    return $this->onlineStorageTtlDays;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudAiplatformV1Featurestore::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Featurestore');
