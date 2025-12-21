<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureView extends \Google\Model
{
  
  public const SERVICE_AGENT_TYPE_SERVICE_AGENT_TYPE_UNSPECIFIED = 'SERVICE_AGENT_TYPE_UNSPECIFIED';
  
  public const SERVICE_AGENT_TYPE_SERVICE_AGENT_TYPE_PROJECT = 'SERVICE_AGENT_TYPE_PROJECT';
  
  public const SERVICE_AGENT_TYPE_SERVICE_AGENT_TYPE_FEATURE_VIEW = 'SERVICE_AGENT_TYPE_FEATURE_VIEW';
  protected $bigQuerySourceType = GoogleCloudAiplatformV1FeatureViewBigQuerySource::class;
  protected $bigQuerySourceDataType = '';
  protected $bigtableMetadataType = GoogleCloudAiplatformV1FeatureViewBigtableMetadata::class;
  protected $bigtableMetadataDataType = '';
  
  public $createTime;
  
  public $etag;
  protected $featureRegistrySourceType = GoogleCloudAiplatformV1FeatureViewFeatureRegistrySource::class;
  protected $featureRegistrySourceDataType = '';
  protected $indexConfigType = GoogleCloudAiplatformV1FeatureViewIndexConfig::class;
  protected $indexConfigDataType = '';
  
  public $labels;
  
  public $name;
  protected $optimizedConfigType = GoogleCloudAiplatformV1FeatureViewOptimizedConfig::class;
  protected $optimizedConfigDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $serviceAccountEmail;
  
  public $serviceAgentType;
  protected $syncConfigType = GoogleCloudAiplatformV1FeatureViewSyncConfig::class;
  protected $syncConfigDataType = '';
  
  public $updateTime;
  protected $vertexRagSourceType = GoogleCloudAiplatformV1FeatureViewVertexRagSource::class;
  protected $vertexRagSourceDataType = '';

  
  public function setBigQuerySource(GoogleCloudAiplatformV1FeatureViewBigQuerySource $bigQuerySource)
  {
    $this->bigQuerySource = $bigQuerySource;
  }
  
  public function getBigQuerySource()
  {
    return $this->bigQuerySource;
  }
  
  public function setBigtableMetadata(GoogleCloudAiplatformV1FeatureViewBigtableMetadata $bigtableMetadata)
  {
    $this->bigtableMetadata = $bigtableMetadata;
  }
  
  public function getBigtableMetadata()
  {
    return $this->bigtableMetadata;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFeatureRegistrySource(GoogleCloudAiplatformV1FeatureViewFeatureRegistrySource $featureRegistrySource)
  {
    $this->featureRegistrySource = $featureRegistrySource;
  }
  
  public function getFeatureRegistrySource()
  {
    return $this->featureRegistrySource;
  }
  
  public function setIndexConfig(GoogleCloudAiplatformV1FeatureViewIndexConfig $indexConfig)
  {
    $this->indexConfig = $indexConfig;
  }
  
  public function getIndexConfig()
  {
    return $this->indexConfig;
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
  
  public function setOptimizedConfig(GoogleCloudAiplatformV1FeatureViewOptimizedConfig $optimizedConfig)
  {
    $this->optimizedConfig = $optimizedConfig;
  }
  
  public function getOptimizedConfig()
  {
    return $this->optimizedConfig;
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
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setServiceAgentType($serviceAgentType)
  {
    $this->serviceAgentType = $serviceAgentType;
  }
  
  public function getServiceAgentType()
  {
    return $this->serviceAgentType;
  }
  
  public function setSyncConfig(GoogleCloudAiplatformV1FeatureViewSyncConfig $syncConfig)
  {
    $this->syncConfig = $syncConfig;
  }
  
  public function getSyncConfig()
  {
    return $this->syncConfig;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVertexRagSource(GoogleCloudAiplatformV1FeatureViewVertexRagSource $vertexRagSource)
  {
    $this->vertexRagSource = $vertexRagSource;
  }
  
  public function getVertexRagSource()
  {
    return $this->vertexRagSource;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureView::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureView');
