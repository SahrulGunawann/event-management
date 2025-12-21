<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfig extends \Google\Collection
{
  
  public const DATA_STORE_TYPE_DATA_STORE_TYPE_UNSPECIFIED = 'DATA_STORE_TYPE_UNSPECIFIED';
  
  public const DATA_STORE_TYPE_SITE_SEARCH = 'SITE_SEARCH';
  
  public const DATA_STORE_TYPE_STRUCTURED = 'STRUCTURED';
  
  public const DATA_STORE_TYPE_UNSTRUCTURED = 'UNSTRUCTURED';
  
  public const DATA_STORE_TYPE_BLENDED = 'BLENDED';
  
  public const INDUSTRY_VERTICAL_INDUSTRY_VERTICAL_UNSPECIFIED = 'INDUSTRY_VERTICAL_UNSPECIFIED';
  
  public const INDUSTRY_VERTICAL_GENERIC = 'GENERIC';
  
  public const INDUSTRY_VERTICAL_MEDIA = 'MEDIA';
  
  public const INDUSTRY_VERTICAL_HEALTHCARE_FHIR = 'HEALTHCARE_FHIR';
  
  public const RESULT_DISPLAY_TYPE_RESULT_DISPLAY_TYPE_UNSPECIFIED = 'RESULT_DISPLAY_TYPE_UNSPECIFIED';
  
  public const RESULT_DISPLAY_TYPE_SNIPPET = 'SNIPPET';
  
  public const RESULT_DISPLAY_TYPE_EXTRACTIVE_ANSWER = 'EXTRACTIVE_ANSWER';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_UNSPECIFIED = 'SOLUTION_TYPE_UNSPECIFIED';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_RECOMMENDATION = 'SOLUTION_TYPE_RECOMMENDATION';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_SEARCH = 'SOLUTION_TYPE_SEARCH';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_CHAT = 'SOLUTION_TYPE_CHAT';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_GENERATIVE_CHAT = 'SOLUTION_TYPE_GENERATIVE_CHAT';
  protected $collection_key = 'facetField';
  protected $accessSettingsType = GoogleCloudDiscoveryengineV1WidgetConfigAccessSettings::class;
  protected $accessSettingsDataType = '';
  
  public $allowPublicAccess;
  
  public $allowlistedDomains;
  protected $assistantSettingsType = GoogleCloudDiscoveryengineV1WidgetConfigAssistantSettings::class;
  protected $assistantSettingsDataType = '';
  protected $collectionComponentsType = GoogleCloudDiscoveryengineV1WidgetConfigCollectionComponent::class;
  protected $collectionComponentsDataType = 'array';
  
  public $configId;
  protected $contentSearchSpecType = GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpec::class;
  protected $contentSearchSpecDataType = '';
  
  public $createTime;
  protected $customerProvidedConfigType = GoogleCloudDiscoveryengineV1WidgetConfigCustomerProvidedConfig::class;
  protected $customerProvidedConfigDataType = '';
  
  public $dataStoreType;
  protected $dataStoreUiConfigsType = GoogleCloudDiscoveryengineV1WidgetConfigDataStoreUiConfig::class;
  protected $dataStoreUiConfigsDataType = 'array';
  
  public $defaultSearchRequestOrderBy;
  
  public $displayName;
  
  public $enableAutocomplete;
  
  public $enableConversationalSearch;
  
  public $enablePrivateKnowledgeGraph;
  
  public $enableQualityFeedback;
  
  public $enableResultScore;
  
  public $enableSafeSearch;
  
  public $enableSearchAsYouType;
  
  public $enableSnippetResultSummary;
  
  public $enableSummarization;
  
  public $enableWebApp;
  protected $facetFieldType = GoogleCloudDiscoveryengineV1WidgetConfigFacetField::class;
  protected $facetFieldDataType = 'array';
  protected $fieldsUiComponentsMapType = GoogleCloudDiscoveryengineV1WidgetConfigUIComponentField::class;
  protected $fieldsUiComponentsMapDataType = 'map';
  
  public $geminiBundle;
  protected $homepageSettingType = GoogleCloudDiscoveryengineV1WidgetConfigHomepageSetting::class;
  protected $homepageSettingDataType = '';
  
  public $industryVertical;
  
  public $llmEnabled;
  
  public $minimumDataTermAccepted;
  
  public $name;
  
  public $resultDisplayType;
  
  public $solutionType;
  protected $uiBrandingType = GoogleCloudDiscoveryengineV1WidgetConfigUiBrandingSettings::class;
  protected $uiBrandingDataType = '';
  protected $uiSettingsType = GoogleCloudDiscoveryengineV1WidgetConfigUiSettings::class;
  protected $uiSettingsDataType = '';
  
  public $updateTime;

  
  public function setAccessSettings(GoogleCloudDiscoveryengineV1WidgetConfigAccessSettings $accessSettings)
  {
    $this->accessSettings = $accessSettings;
  }
  
  public function getAccessSettings()
  {
    return $this->accessSettings;
  }
  
  public function setAllowPublicAccess($allowPublicAccess)
  {
    $this->allowPublicAccess = $allowPublicAccess;
  }
  
  public function getAllowPublicAccess()
  {
    return $this->allowPublicAccess;
  }
  
  public function setAllowlistedDomains($allowlistedDomains)
  {
    $this->allowlistedDomains = $allowlistedDomains;
  }
  
  public function getAllowlistedDomains()
  {
    return $this->allowlistedDomains;
  }
  
  public function setAssistantSettings(GoogleCloudDiscoveryengineV1WidgetConfigAssistantSettings $assistantSettings)
  {
    $this->assistantSettings = $assistantSettings;
  }
  
  public function getAssistantSettings()
  {
    return $this->assistantSettings;
  }
  
  public function setCollectionComponents($collectionComponents)
  {
    $this->collectionComponents = $collectionComponents;
  }
  
  public function getCollectionComponents()
  {
    return $this->collectionComponents;
  }
  
  public function setConfigId($configId)
  {
    $this->configId = $configId;
  }
  
  public function getConfigId()
  {
    return $this->configId;
  }
  
  public function setContentSearchSpec(GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpec $contentSearchSpec)
  {
    $this->contentSearchSpec = $contentSearchSpec;
  }
  
  public function getContentSearchSpec()
  {
    return $this->contentSearchSpec;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomerProvidedConfig(GoogleCloudDiscoveryengineV1WidgetConfigCustomerProvidedConfig $customerProvidedConfig)
  {
    $this->customerProvidedConfig = $customerProvidedConfig;
  }
  
  public function getCustomerProvidedConfig()
  {
    return $this->customerProvidedConfig;
  }
  
  public function setDataStoreType($dataStoreType)
  {
    $this->dataStoreType = $dataStoreType;
  }
  
  public function getDataStoreType()
  {
    return $this->dataStoreType;
  }
  
  public function setDataStoreUiConfigs($dataStoreUiConfigs)
  {
    $this->dataStoreUiConfigs = $dataStoreUiConfigs;
  }
  
  public function getDataStoreUiConfigs()
  {
    return $this->dataStoreUiConfigs;
  }
  
  public function setDefaultSearchRequestOrderBy($defaultSearchRequestOrderBy)
  {
    $this->defaultSearchRequestOrderBy = $defaultSearchRequestOrderBy;
  }
  
  public function getDefaultSearchRequestOrderBy()
  {
    return $this->defaultSearchRequestOrderBy;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableAutocomplete($enableAutocomplete)
  {
    $this->enableAutocomplete = $enableAutocomplete;
  }
  
  public function getEnableAutocomplete()
  {
    return $this->enableAutocomplete;
  }
  
  public function setEnableConversationalSearch($enableConversationalSearch)
  {
    $this->enableConversationalSearch = $enableConversationalSearch;
  }
  
  public function getEnableConversationalSearch()
  {
    return $this->enableConversationalSearch;
  }
  
  public function setEnablePrivateKnowledgeGraph($enablePrivateKnowledgeGraph)
  {
    $this->enablePrivateKnowledgeGraph = $enablePrivateKnowledgeGraph;
  }
  
  public function getEnablePrivateKnowledgeGraph()
  {
    return $this->enablePrivateKnowledgeGraph;
  }
  
  public function setEnableQualityFeedback($enableQualityFeedback)
  {
    $this->enableQualityFeedback = $enableQualityFeedback;
  }
  
  public function getEnableQualityFeedback()
  {
    return $this->enableQualityFeedback;
  }
  
  public function setEnableResultScore($enableResultScore)
  {
    $this->enableResultScore = $enableResultScore;
  }
  
  public function getEnableResultScore()
  {
    return $this->enableResultScore;
  }
  
  public function setEnableSafeSearch($enableSafeSearch)
  {
    $this->enableSafeSearch = $enableSafeSearch;
  }
  
  public function getEnableSafeSearch()
  {
    return $this->enableSafeSearch;
  }
  
  public function setEnableSearchAsYouType($enableSearchAsYouType)
  {
    $this->enableSearchAsYouType = $enableSearchAsYouType;
  }
  
  public function getEnableSearchAsYouType()
  {
    return $this->enableSearchAsYouType;
  }
  
  public function setEnableSnippetResultSummary($enableSnippetResultSummary)
  {
    $this->enableSnippetResultSummary = $enableSnippetResultSummary;
  }
  
  public function getEnableSnippetResultSummary()
  {
    return $this->enableSnippetResultSummary;
  }
  
  public function setEnableSummarization($enableSummarization)
  {
    $this->enableSummarization = $enableSummarization;
  }
  
  public function getEnableSummarization()
  {
    return $this->enableSummarization;
  }
  
  public function setEnableWebApp($enableWebApp)
  {
    $this->enableWebApp = $enableWebApp;
  }
  
  public function getEnableWebApp()
  {
    return $this->enableWebApp;
  }
  
  public function setFacetField($facetField)
  {
    $this->facetField = $facetField;
  }
  
  public function getFacetField()
  {
    return $this->facetField;
  }
  
  public function setFieldsUiComponentsMap($fieldsUiComponentsMap)
  {
    $this->fieldsUiComponentsMap = $fieldsUiComponentsMap;
  }
  
  public function getFieldsUiComponentsMap()
  {
    return $this->fieldsUiComponentsMap;
  }
  
  public function setGeminiBundle($geminiBundle)
  {
    $this->geminiBundle = $geminiBundle;
  }
  
  public function getGeminiBundle()
  {
    return $this->geminiBundle;
  }
  
  public function setHomepageSetting(GoogleCloudDiscoveryengineV1WidgetConfigHomepageSetting $homepageSetting)
  {
    $this->homepageSetting = $homepageSetting;
  }
  
  public function getHomepageSetting()
  {
    return $this->homepageSetting;
  }
  
  public function setIndustryVertical($industryVertical)
  {
    $this->industryVertical = $industryVertical;
  }
  
  public function getIndustryVertical()
  {
    return $this->industryVertical;
  }
  
  public function setLlmEnabled($llmEnabled)
  {
    $this->llmEnabled = $llmEnabled;
  }
  
  public function getLlmEnabled()
  {
    return $this->llmEnabled;
  }
  
  public function setMinimumDataTermAccepted($minimumDataTermAccepted)
  {
    $this->minimumDataTermAccepted = $minimumDataTermAccepted;
  }
  
  public function getMinimumDataTermAccepted()
  {
    return $this->minimumDataTermAccepted;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResultDisplayType($resultDisplayType)
  {
    $this->resultDisplayType = $resultDisplayType;
  }
  
  public function getResultDisplayType()
  {
    return $this->resultDisplayType;
  }
  
  public function setSolutionType($solutionType)
  {
    $this->solutionType = $solutionType;
  }
  
  public function getSolutionType()
  {
    return $this->solutionType;
  }
  
  public function setUiBranding(GoogleCloudDiscoveryengineV1WidgetConfigUiBrandingSettings $uiBranding)
  {
    $this->uiBranding = $uiBranding;
  }
  
  public function getUiBranding()
  {
    return $this->uiBranding;
  }
  
  public function setUiSettings(GoogleCloudDiscoveryengineV1WidgetConfigUiSettings $uiSettings)
  {
    $this->uiSettings = $uiSettings;
  }
  
  public function getUiSettings()
  {
    return $this->uiSettings;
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


class_alias(GoogleCloudDiscoveryengineV1WidgetConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfig');
