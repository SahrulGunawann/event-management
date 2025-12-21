<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaEngine extends \Google\Collection
{
  
  public const APP_TYPE_APP_TYPE_UNSPECIFIED = 'APP_TYPE_UNSPECIFIED';
  
  public const APP_TYPE_APP_TYPE_INTRANET = 'APP_TYPE_INTRANET';
  
  public const CONFIGURABLE_BILLING_APPROACH_CONFIGURABLE_BILLING_APPROACH_UNSPECIFIED = 'CONFIGURABLE_BILLING_APPROACH_UNSPECIFIED';
  
  public const CONFIGURABLE_BILLING_APPROACH_CONFIGURABLE_BILLING_APPROACH_ENABLED = 'CONFIGURABLE_BILLING_APPROACH_ENABLED';
  
  public const INDUSTRY_VERTICAL_INDUSTRY_VERTICAL_UNSPECIFIED = 'INDUSTRY_VERTICAL_UNSPECIFIED';
  
  public const INDUSTRY_VERTICAL_GENERIC = 'GENERIC';
  
  public const INDUSTRY_VERTICAL_MEDIA = 'MEDIA';
  
  public const INDUSTRY_VERTICAL_HEALTHCARE_FHIR = 'HEALTHCARE_FHIR';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_UNSPECIFIED = 'SOLUTION_TYPE_UNSPECIFIED';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_RECOMMENDATION = 'SOLUTION_TYPE_RECOMMENDATION';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_SEARCH = 'SOLUTION_TYPE_SEARCH';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_CHAT = 'SOLUTION_TYPE_CHAT';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_GENERATIVE_CHAT = 'SOLUTION_TYPE_GENERATIVE_CHAT';
  protected $collection_key = 'dataStoreIds';
  
  public $appType;
  protected $chatEngineConfigType = GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfig::class;
  protected $chatEngineConfigDataType = '';
  protected $chatEngineMetadataType = GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata::class;
  protected $chatEngineMetadataDataType = '';
  protected $cmekConfigType = GoogleCloudDiscoveryengineV1alphaCmekConfig::class;
  protected $cmekConfigDataType = '';
  protected $commonConfigType = GoogleCloudDiscoveryengineV1alphaEngineCommonConfig::class;
  protected $commonConfigDataType = '';
  
  public $configurableBillingApproach;
  
  public $createTime;
  
  public $dataStoreIds;
  
  public $disableAnalytics;
  
  public $displayName;
  
  public $features;
  
  public $industryVertical;
  protected $mediaRecommendationEngineConfigType = GoogleCloudDiscoveryengineV1alphaEngineMediaRecommendationEngineConfig::class;
  protected $mediaRecommendationEngineConfigDataType = '';
  
  public $modelConfigs;
  
  public $name;
  protected $recommendationMetadataType = GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata::class;
  protected $recommendationMetadataDataType = '';
  protected $searchEngineConfigType = GoogleCloudDiscoveryengineV1alphaEngineSearchEngineConfig::class;
  protected $searchEngineConfigDataType = '';
  protected $similarDocumentsConfigType = GoogleCloudDiscoveryengineV1alphaEngineSimilarDocumentsEngineConfig::class;
  protected $similarDocumentsConfigDataType = '';
  
  public $solutionType;
  
  public $updateTime;

  
  public function setAppType($appType)
  {
    $this->appType = $appType;
  }
  
  public function getAppType()
  {
    return $this->appType;
  }
  
  public function setChatEngineConfig(GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfig $chatEngineConfig)
  {
    $this->chatEngineConfig = $chatEngineConfig;
  }
  
  public function getChatEngineConfig()
  {
    return $this->chatEngineConfig;
  }
  
  public function setChatEngineMetadata(GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata $chatEngineMetadata)
  {
    $this->chatEngineMetadata = $chatEngineMetadata;
  }
  
  public function getChatEngineMetadata()
  {
    return $this->chatEngineMetadata;
  }
  
  public function setCmekConfig(GoogleCloudDiscoveryengineV1alphaCmekConfig $cmekConfig)
  {
    $this->cmekConfig = $cmekConfig;
  }
  
  public function getCmekConfig()
  {
    return $this->cmekConfig;
  }
  
  public function setCommonConfig(GoogleCloudDiscoveryengineV1alphaEngineCommonConfig $commonConfig)
  {
    $this->commonConfig = $commonConfig;
  }
  
  public function getCommonConfig()
  {
    return $this->commonConfig;
  }
  
  public function setConfigurableBillingApproach($configurableBillingApproach)
  {
    $this->configurableBillingApproach = $configurableBillingApproach;
  }
  
  public function getConfigurableBillingApproach()
  {
    return $this->configurableBillingApproach;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataStoreIds($dataStoreIds)
  {
    $this->dataStoreIds = $dataStoreIds;
  }
  
  public function getDataStoreIds()
  {
    return $this->dataStoreIds;
  }
  
  public function setDisableAnalytics($disableAnalytics)
  {
    $this->disableAnalytics = $disableAnalytics;
  }
  
  public function getDisableAnalytics()
  {
    return $this->disableAnalytics;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setIndustryVertical($industryVertical)
  {
    $this->industryVertical = $industryVertical;
  }
  
  public function getIndustryVertical()
  {
    return $this->industryVertical;
  }
  
  public function setMediaRecommendationEngineConfig(GoogleCloudDiscoveryengineV1alphaEngineMediaRecommendationEngineConfig $mediaRecommendationEngineConfig)
  {
    $this->mediaRecommendationEngineConfig = $mediaRecommendationEngineConfig;
  }
  
  public function getMediaRecommendationEngineConfig()
  {
    return $this->mediaRecommendationEngineConfig;
  }
  
  public function setModelConfigs($modelConfigs)
  {
    $this->modelConfigs = $modelConfigs;
  }
  
  public function getModelConfigs()
  {
    return $this->modelConfigs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecommendationMetadata(GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata $recommendationMetadata)
  {
    $this->recommendationMetadata = $recommendationMetadata;
  }
  
  public function getRecommendationMetadata()
  {
    return $this->recommendationMetadata;
  }
  
  public function setSearchEngineConfig(GoogleCloudDiscoveryengineV1alphaEngineSearchEngineConfig $searchEngineConfig)
  {
    $this->searchEngineConfig = $searchEngineConfig;
  }
  
  public function getSearchEngineConfig()
  {
    return $this->searchEngineConfig;
  }
  
  public function setSimilarDocumentsConfig(GoogleCloudDiscoveryengineV1alphaEngineSimilarDocumentsEngineConfig $similarDocumentsConfig)
  {
    $this->similarDocumentsConfig = $similarDocumentsConfig;
  }
  
  public function getSimilarDocumentsConfig()
  {
    return $this->similarDocumentsConfig;
  }
  
  public function setSolutionType($solutionType)
  {
    $this->solutionType = $solutionType;
  }
  
  public function getSolutionType()
  {
    return $this->solutionType;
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


class_alias(GoogleCloudDiscoveryengineV1alphaEngine::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEngine');
