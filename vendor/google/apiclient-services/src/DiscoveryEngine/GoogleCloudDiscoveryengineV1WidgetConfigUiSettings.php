<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigUiSettings extends \Google\Collection
{
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_UNSPECIFIED = 'INTERACTION_TYPE_UNSPECIFIED';
  
  public const INTERACTION_TYPE_SEARCH_ONLY = 'SEARCH_ONLY';
  
  public const INTERACTION_TYPE_SEARCH_WITH_ANSWER = 'SEARCH_WITH_ANSWER';
  
  public const INTERACTION_TYPE_SEARCH_WITH_FOLLOW_UPS = 'SEARCH_WITH_FOLLOW_UPS';
  
  public const RESULT_DESCRIPTION_TYPE_RESULT_DISPLAY_TYPE_UNSPECIFIED = 'RESULT_DISPLAY_TYPE_UNSPECIFIED';
  
  public const RESULT_DESCRIPTION_TYPE_SNIPPET = 'SNIPPET';
  
  public const RESULT_DESCRIPTION_TYPE_EXTRACTIVE_ANSWER = 'EXTRACTIVE_ANSWER';
  protected $collection_key = 'dataStoreUiConfigs';
  protected $dataStoreUiConfigsType = GoogleCloudDiscoveryengineV1WidgetConfigDataStoreUiConfig::class;
  protected $dataStoreUiConfigsDataType = 'array';
  
  public $defaultSearchRequestOrderBy;
  
  public $disableUserEventsCollection;
  
  public $enableAutocomplete;
  
  public $enableCreateAgentButton;
  
  public $enablePeopleSearch;
  
  public $enableQualityFeedback;
  
  public $enableSafeSearch;
  
  public $enableSearchAsYouType;
  
  public $enableVisualContentSummary;
  
  public $features;
  protected $generativeAnswerConfigType = GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsGenerativeAnswerConfig::class;
  protected $generativeAnswerConfigDataType = '';
  
  public $interactionType;
  
  public $modelConfigs;
  
  public $resultDescriptionType;

  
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
  
  public function setDisableUserEventsCollection($disableUserEventsCollection)
  {
    $this->disableUserEventsCollection = $disableUserEventsCollection;
  }
  
  public function getDisableUserEventsCollection()
  {
    return $this->disableUserEventsCollection;
  }
  
  public function setEnableAutocomplete($enableAutocomplete)
  {
    $this->enableAutocomplete = $enableAutocomplete;
  }
  
  public function getEnableAutocomplete()
  {
    return $this->enableAutocomplete;
  }
  
  public function setEnableCreateAgentButton($enableCreateAgentButton)
  {
    $this->enableCreateAgentButton = $enableCreateAgentButton;
  }
  
  public function getEnableCreateAgentButton()
  {
    return $this->enableCreateAgentButton;
  }
  
  public function setEnablePeopleSearch($enablePeopleSearch)
  {
    $this->enablePeopleSearch = $enablePeopleSearch;
  }
  
  public function getEnablePeopleSearch()
  {
    return $this->enablePeopleSearch;
  }
  
  public function setEnableQualityFeedback($enableQualityFeedback)
  {
    $this->enableQualityFeedback = $enableQualityFeedback;
  }
  
  public function getEnableQualityFeedback()
  {
    return $this->enableQualityFeedback;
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
  
  public function setEnableVisualContentSummary($enableVisualContentSummary)
  {
    $this->enableVisualContentSummary = $enableVisualContentSummary;
  }
  
  public function getEnableVisualContentSummary()
  {
    return $this->enableVisualContentSummary;
  }
  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setGenerativeAnswerConfig(GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsGenerativeAnswerConfig $generativeAnswerConfig)
  {
    $this->generativeAnswerConfig = $generativeAnswerConfig;
  }
  
  public function getGenerativeAnswerConfig()
  {
    return $this->generativeAnswerConfig;
  }
  
  public function setInteractionType($interactionType)
  {
    $this->interactionType = $interactionType;
  }
  
  public function getInteractionType()
  {
    return $this->interactionType;
  }
  
  public function setModelConfigs($modelConfigs)
  {
    $this->modelConfigs = $modelConfigs;
  }
  
  public function getModelConfigs()
  {
    return $this->modelConfigs;
  }
  
  public function setResultDescriptionType($resultDescriptionType)
  {
    $this->resultDescriptionType = $resultDescriptionType;
  }
  
  public function getResultDescriptionType()
  {
    return $this->resultDescriptionType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigUiSettings::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigUiSettings');
