<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaConverseConversationRequest extends \Google\Model
{
  protected $boostSpecType = GoogleCloudDiscoveryengineV1betaSearchRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  protected $conversationType = GoogleCloudDiscoveryengineV1betaConversation::class;
  protected $conversationDataType = '';
  
  public $filter;
  protected $queryType = GoogleCloudDiscoveryengineV1betaTextInput::class;
  protected $queryDataType = '';
  
  public $safeSearch;
  
  public $servingConfig;
  protected $summarySpecType = GoogleCloudDiscoveryengineV1betaSearchRequestContentSearchSpecSummarySpec::class;
  protected $summarySpecDataType = '';
  
  public $userLabels;

  
  public function setBoostSpec(GoogleCloudDiscoveryengineV1betaSearchRequestBoostSpec $boostSpec)
  {
    $this->boostSpec = $boostSpec;
  }
  
  public function getBoostSpec()
  {
    return $this->boostSpec;
  }
  
  public function setConversation(GoogleCloudDiscoveryengineV1betaConversation $conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setQuery(GoogleCloudDiscoveryengineV1betaTextInput $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setSafeSearch($safeSearch)
  {
    $this->safeSearch = $safeSearch;
  }
  
  public function getSafeSearch()
  {
    return $this->safeSearch;
  }
  
  public function setServingConfig($servingConfig)
  {
    $this->servingConfig = $servingConfig;
  }
  
  public function getServingConfig()
  {
    return $this->servingConfig;
  }
  
  public function setSummarySpec(GoogleCloudDiscoveryengineV1betaSearchRequestContentSearchSpecSummarySpec $summarySpec)
  {
    $this->summarySpec = $summarySpec;
  }
  
  public function getSummarySpec()
  {
    return $this->summarySpec;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaConverseConversationRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaConverseConversationRequest');
