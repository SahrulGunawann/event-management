<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDataStore extends \Google\Collection
{
  
  public const CONFIGURABLE_BILLING_APPROACH_CONFIGURABLE_BILLING_APPROACH_UNSPECIFIED = 'CONFIGURABLE_BILLING_APPROACH_UNSPECIFIED';
  
  public const CONFIGURABLE_BILLING_APPROACH_CONFIGURABLE_SUBSCRIPTION_INDEXING_CORE = 'CONFIGURABLE_SUBSCRIPTION_INDEXING_CORE';
  
  public const CONFIGURABLE_BILLING_APPROACH_CONFIGURABLE_CONSUMPTION_EMBEDDING = 'CONFIGURABLE_CONSUMPTION_EMBEDDING';
  
  public const CONTENT_CONFIG_CONTENT_CONFIG_UNSPECIFIED = 'CONTENT_CONFIG_UNSPECIFIED';
  
  public const CONTENT_CONFIG_NO_CONTENT = 'NO_CONTENT';
  
  public const CONTENT_CONFIG_CONTENT_REQUIRED = 'CONTENT_REQUIRED';
  
  public const CONTENT_CONFIG_PUBLIC_WEBSITE = 'PUBLIC_WEBSITE';
  
  public const CONTENT_CONFIG_GOOGLE_WORKSPACE = 'GOOGLE_WORKSPACE';
  
  public const INDUSTRY_VERTICAL_INDUSTRY_VERTICAL_UNSPECIFIED = 'INDUSTRY_VERTICAL_UNSPECIFIED';
  
  public const INDUSTRY_VERTICAL_GENERIC = 'GENERIC';
  
  public const INDUSTRY_VERTICAL_MEDIA = 'MEDIA';
  
  public const INDUSTRY_VERTICAL_HEALTHCARE_FHIR = 'HEALTHCARE_FHIR';
  protected $collection_key = 'solutionTypes';
  
  public $aclEnabled;
  protected $advancedSiteSearchConfigType = GoogleCloudDiscoveryengineV1betaAdvancedSiteSearchConfig::class;
  protected $advancedSiteSearchConfigDataType = '';
  protected $billingEstimationType = GoogleCloudDiscoveryengineV1betaDataStoreBillingEstimation::class;
  protected $billingEstimationDataType = '';
  protected $cmekConfigType = GoogleCloudDiscoveryengineV1betaCmekConfig::class;
  protected $cmekConfigDataType = '';
  
  public $configurableBillingApproach;
  
  public $configurableBillingApproachUpdateTime;
  
  public $contentConfig;
  
  public $createTime;
  
  public $defaultSchemaId;
  
  public $displayName;
  protected $documentProcessingConfigType = GoogleCloudDiscoveryengineV1betaDocumentProcessingConfig::class;
  protected $documentProcessingConfigDataType = '';
  protected $healthcareFhirConfigType = GoogleCloudDiscoveryengineV1betaHealthcareFhirConfig::class;
  protected $healthcareFhirConfigDataType = '';
  
  public $identityMappingStore;
  
  public $industryVertical;
  
  public $isInfobotFaqDataStore;
  
  public $kmsKeyName;
  protected $languageInfoType = GoogleCloudDiscoveryengineV1betaLanguageInfo::class;
  protected $languageInfoDataType = '';
  
  public $name;
  protected $naturalLanguageQueryUnderstandingConfigType = GoogleCloudDiscoveryengineV1betaNaturalLanguageQueryUnderstandingConfig::class;
  protected $naturalLanguageQueryUnderstandingConfigDataType = '';
  protected $servingConfigDataStoreType = GoogleCloudDiscoveryengineV1betaDataStoreServingConfigDataStore::class;
  protected $servingConfigDataStoreDataType = '';
  
  public $solutionTypes;
  protected $startingSchemaType = GoogleCloudDiscoveryengineV1betaSchema::class;
  protected $startingSchemaDataType = '';
  protected $workspaceConfigType = GoogleCloudDiscoveryengineV1betaWorkspaceConfig::class;
  protected $workspaceConfigDataType = '';

  
  public function setAclEnabled($aclEnabled)
  {
    $this->aclEnabled = $aclEnabled;
  }
  
  public function getAclEnabled()
  {
    return $this->aclEnabled;
  }
  
  public function setAdvancedSiteSearchConfig(GoogleCloudDiscoveryengineV1betaAdvancedSiteSearchConfig $advancedSiteSearchConfig)
  {
    $this->advancedSiteSearchConfig = $advancedSiteSearchConfig;
  }
  
  public function getAdvancedSiteSearchConfig()
  {
    return $this->advancedSiteSearchConfig;
  }
  
  public function setBillingEstimation(GoogleCloudDiscoveryengineV1betaDataStoreBillingEstimation $billingEstimation)
  {
    $this->billingEstimation = $billingEstimation;
  }
  
  public function getBillingEstimation()
  {
    return $this->billingEstimation;
  }
  
  public function setCmekConfig(GoogleCloudDiscoveryengineV1betaCmekConfig $cmekConfig)
  {
    $this->cmekConfig = $cmekConfig;
  }
  
  public function getCmekConfig()
  {
    return $this->cmekConfig;
  }
  
  public function setConfigurableBillingApproach($configurableBillingApproach)
  {
    $this->configurableBillingApproach = $configurableBillingApproach;
  }
  
  public function getConfigurableBillingApproach()
  {
    return $this->configurableBillingApproach;
  }
  
  public function setConfigurableBillingApproachUpdateTime($configurableBillingApproachUpdateTime)
  {
    $this->configurableBillingApproachUpdateTime = $configurableBillingApproachUpdateTime;
  }
  
  public function getConfigurableBillingApproachUpdateTime()
  {
    return $this->configurableBillingApproachUpdateTime;
  }
  
  public function setContentConfig($contentConfig)
  {
    $this->contentConfig = $contentConfig;
  }
  
  public function getContentConfig()
  {
    return $this->contentConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefaultSchemaId($defaultSchemaId)
  {
    $this->defaultSchemaId = $defaultSchemaId;
  }
  
  public function getDefaultSchemaId()
  {
    return $this->defaultSchemaId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentProcessingConfig(GoogleCloudDiscoveryengineV1betaDocumentProcessingConfig $documentProcessingConfig)
  {
    $this->documentProcessingConfig = $documentProcessingConfig;
  }
  
  public function getDocumentProcessingConfig()
  {
    return $this->documentProcessingConfig;
  }
  
  public function setHealthcareFhirConfig(GoogleCloudDiscoveryengineV1betaHealthcareFhirConfig $healthcareFhirConfig)
  {
    $this->healthcareFhirConfig = $healthcareFhirConfig;
  }
  
  public function getHealthcareFhirConfig()
  {
    return $this->healthcareFhirConfig;
  }
  
  public function setIdentityMappingStore($identityMappingStore)
  {
    $this->identityMappingStore = $identityMappingStore;
  }
  
  public function getIdentityMappingStore()
  {
    return $this->identityMappingStore;
  }
  
  public function setIndustryVertical($industryVertical)
  {
    $this->industryVertical = $industryVertical;
  }
  
  public function getIndustryVertical()
  {
    return $this->industryVertical;
  }
  
  public function setIsInfobotFaqDataStore($isInfobotFaqDataStore)
  {
    $this->isInfobotFaqDataStore = $isInfobotFaqDataStore;
  }
  
  public function getIsInfobotFaqDataStore()
  {
    return $this->isInfobotFaqDataStore;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLanguageInfo(GoogleCloudDiscoveryengineV1betaLanguageInfo $languageInfo)
  {
    $this->languageInfo = $languageInfo;
  }
  
  public function getLanguageInfo()
  {
    return $this->languageInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNaturalLanguageQueryUnderstandingConfig(GoogleCloudDiscoveryengineV1betaNaturalLanguageQueryUnderstandingConfig $naturalLanguageQueryUnderstandingConfig)
  {
    $this->naturalLanguageQueryUnderstandingConfig = $naturalLanguageQueryUnderstandingConfig;
  }
  
  public function getNaturalLanguageQueryUnderstandingConfig()
  {
    return $this->naturalLanguageQueryUnderstandingConfig;
  }
  
  public function setServingConfigDataStore(GoogleCloudDiscoveryengineV1betaDataStoreServingConfigDataStore $servingConfigDataStore)
  {
    $this->servingConfigDataStore = $servingConfigDataStore;
  }
  
  public function getServingConfigDataStore()
  {
    return $this->servingConfigDataStore;
  }
  
  public function setSolutionTypes($solutionTypes)
  {
    $this->solutionTypes = $solutionTypes;
  }
  
  public function getSolutionTypes()
  {
    return $this->solutionTypes;
  }
  
  public function setStartingSchema(GoogleCloudDiscoveryengineV1betaSchema $startingSchema)
  {
    $this->startingSchema = $startingSchema;
  }
  
  public function getStartingSchema()
  {
    return $this->startingSchema;
  }
  
  public function setWorkspaceConfig(GoogleCloudDiscoveryengineV1betaWorkspaceConfig $workspaceConfig)
  {
    $this->workspaceConfig = $workspaceConfig;
  }
  
  public function getWorkspaceConfig()
  {
    return $this->workspaceConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaDataStore::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDataStore');
