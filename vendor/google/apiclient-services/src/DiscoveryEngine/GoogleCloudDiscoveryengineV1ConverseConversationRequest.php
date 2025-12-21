<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ConverseConversationRequest extends \Google\Model
{
  protected $boostSpecType = GoogleCloudDiscoveryengineV1SearchRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  protected $conversationType = GoogleCloudDiscoveryengineV1Conversation::class;
  protected $conversationDataType = '';
  
  public $filter;
  protected $queryType = GoogleCloudDiscoveryengineV1TextInput::class;
  protected $queryDataType = '';
  
  public $safeSearch;
  
  public $servingConfig;
  protected $summarySpecType = GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpecSummarySpec::class;
  protected $summarySpecDataType = '';
  
  public $userLabels;

  
  public function setBoostSpec(GoogleCloudDiscoveryengineV1SearchRequestBoostSpec $boostSpec)
  {
    $this->boostSpec = $boostSpec;
  }
  
  public function getBoostSpec()
  {
    return $this->boostSpec;
  }
  
  public function setConversation(GoogleCloudDiscoveryengineV1Conversation $conversation)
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
  
  public function setQuery(GoogleCloudDiscoveryengineV1TextInput $query)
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
  
  public function setSummarySpec(GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpecSummarySpec $summarySpec)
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


class_alias(GoogleCloudDiscoveryengineV1ConverseConversationRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ConverseConversationRequest');
