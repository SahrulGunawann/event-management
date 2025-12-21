<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3QueryParameters extends \Google\Collection
{
  protected $collection_key = 'sessionEntityTypes';
  
  public $analyzeQueryTextSentiment;
  
  public $channel;
  
  public $currentPage;
  
  public $currentPlaybook;
  
  public $disableWebhook;
  
  public $endUserMetadata;
  
  public $flowVersions;
  protected $geoLocationType = GoogleTypeLatLng::class;
  protected $geoLocationDataType = '';
  protected $llmModelSettingsType = GoogleCloudDialogflowCxV3LlmModelSettings::class;
  protected $llmModelSettingsDataType = '';
  
  public $parameterScope;
  
  public $parameters;
  
  public $payload;
  
  public $populateDataStoreConnectionSignals;
  protected $searchConfigType = GoogleCloudDialogflowCxV3SearchConfig::class;
  protected $searchConfigDataType = '';
  protected $sessionEntityTypesType = GoogleCloudDialogflowCxV3SessionEntityType::class;
  protected $sessionEntityTypesDataType = 'array';
  
  public $sessionTtl;
  
  public $timeZone;
  
  public $webhookHeaders;

  
  public function setAnalyzeQueryTextSentiment($analyzeQueryTextSentiment)
  {
    $this->analyzeQueryTextSentiment = $analyzeQueryTextSentiment;
  }
  
  public function getAnalyzeQueryTextSentiment()
  {
    return $this->analyzeQueryTextSentiment;
  }
  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setCurrentPage($currentPage)
  {
    $this->currentPage = $currentPage;
  }
  
  public function getCurrentPage()
  {
    return $this->currentPage;
  }
  
  public function setCurrentPlaybook($currentPlaybook)
  {
    $this->currentPlaybook = $currentPlaybook;
  }
  
  public function getCurrentPlaybook()
  {
    return $this->currentPlaybook;
  }
  
  public function setDisableWebhook($disableWebhook)
  {
    $this->disableWebhook = $disableWebhook;
  }
  
  public function getDisableWebhook()
  {
    return $this->disableWebhook;
  }
  
  public function setEndUserMetadata($endUserMetadata)
  {
    $this->endUserMetadata = $endUserMetadata;
  }
  
  public function getEndUserMetadata()
  {
    return $this->endUserMetadata;
  }
  
  public function setFlowVersions($flowVersions)
  {
    $this->flowVersions = $flowVersions;
  }
  
  public function getFlowVersions()
  {
    return $this->flowVersions;
  }
  
  public function setGeoLocation(GoogleTypeLatLng $geoLocation)
  {
    $this->geoLocation = $geoLocation;
  }
  
  public function getGeoLocation()
  {
    return $this->geoLocation;
  }
  
  public function setLlmModelSettings(GoogleCloudDialogflowCxV3LlmModelSettings $llmModelSettings)
  {
    $this->llmModelSettings = $llmModelSettings;
  }
  
  public function getLlmModelSettings()
  {
    return $this->llmModelSettings;
  }
  
  public function setParameterScope($parameterScope)
  {
    $this->parameterScope = $parameterScope;
  }
  
  public function getParameterScope()
  {
    return $this->parameterScope;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setPopulateDataStoreConnectionSignals($populateDataStoreConnectionSignals)
  {
    $this->populateDataStoreConnectionSignals = $populateDataStoreConnectionSignals;
  }
  
  public function getPopulateDataStoreConnectionSignals()
  {
    return $this->populateDataStoreConnectionSignals;
  }
  
  public function setSearchConfig(GoogleCloudDialogflowCxV3SearchConfig $searchConfig)
  {
    $this->searchConfig = $searchConfig;
  }
  
  public function getSearchConfig()
  {
    return $this->searchConfig;
  }
  
  public function setSessionEntityTypes($sessionEntityTypes)
  {
    $this->sessionEntityTypes = $sessionEntityTypes;
  }
  
  public function getSessionEntityTypes()
  {
    return $this->sessionEntityTypes;
  }
  
  public function setSessionTtl($sessionTtl)
  {
    $this->sessionTtl = $sessionTtl;
  }
  
  public function getSessionTtl()
  {
    return $this->sessionTtl;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setWebhookHeaders($webhookHeaders)
  {
    $this->webhookHeaders = $webhookHeaders;
  }
  
  public function getWebhookHeaders()
  {
    return $this->webhookHeaders;
  }
}


class_alias(GoogleCloudDialogflowCxV3QueryParameters::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3QueryParameters');
