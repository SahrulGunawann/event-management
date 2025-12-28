<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureOnlineStore extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STABLE = 'STABLE';
  
  public const STATE_UPDATING = 'UPDATING';
  protected $bigtableType = GoogleCloudAiplatformV1FeatureOnlineStoreBigtable::class;
  protected $bigtableDataType = '';
  
  public $createTime;
  protected $dedicatedServingEndpointType = GoogleCloudAiplatformV1FeatureOnlineStoreDedicatedServingEndpoint::class;
  protected $dedicatedServingEndpointDataType = '';
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $optimizedType = GoogleCloudAiplatformV1FeatureOnlineStoreOptimized::class;
  protected $optimizedDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $updateTime;

  
  public function setBigtable(GoogleCloudAiplatformV1FeatureOnlineStoreBigtable $bigtable)
  {
    $this->bigtable = $bigtable;
  }
  
  public function getBigtable()
  {
    return $this->bigtable;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDedicatedServingEndpoint(GoogleCloudAiplatformV1FeatureOnlineStoreDedicatedServingEndpoint $dedicatedServingEndpoint)
  {
    $this->dedicatedServingEndpoint = $dedicatedServingEndpoint;
  }
  
  public function getDedicatedServingEndpoint()
  {
    return $this->dedicatedServingEndpoint;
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
  
  public function setOptimized(GoogleCloudAiplatformV1FeatureOnlineStoreOptimized $optimized)
  {
    $this->optimized = $optimized;
  }
  
  public function getOptimized()
  {
    return $this->optimized;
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


class_alias(GoogleCloudAiplatformV1FeatureOnlineStore::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureOnlineStore');
