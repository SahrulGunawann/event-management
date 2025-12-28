<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchResponseConversationalSearchResult extends \Google\Collection
{
  protected $collection_key = 'suggestedAnswers';
  protected $additionalFilterType = GoogleCloudRetailV2SearchResponseConversationalSearchResultAdditionalFilter::class;
  protected $additionalFilterDataType = '';
  protected $additionalFiltersType = GoogleCloudRetailV2SearchResponseConversationalSearchResultAdditionalFilter::class;
  protected $additionalFiltersDataType = 'array';
  
  public $conversationId;
  
  public $followupQuestion;
  
  public $refinedQuery;
  protected $suggestedAnswersType = GoogleCloudRetailV2SearchResponseConversationalSearchResultSuggestedAnswer::class;
  protected $suggestedAnswersDataType = 'array';

  
  public function setAdditionalFilter(GoogleCloudRetailV2SearchResponseConversationalSearchResultAdditionalFilter $additionalFilter)
  {
    $this->additionalFilter = $additionalFilter;
  }
  
  public function getAdditionalFilter()
  {
    return $this->additionalFilter;
  }
  
  public function setAdditionalFilters($additionalFilters)
  {
    $this->additionalFilters = $additionalFilters;
  }
  
  public function getAdditionalFilters()
  {
    return $this->additionalFilters;
  }
  
  public function setConversationId($conversationId)
  {
    $this->conversationId = $conversationId;
  }
  
  public function getConversationId()
  {
    return $this->conversationId;
  }
  
  public function setFollowupQuestion($followupQuestion)
  {
    $this->followupQuestion = $followupQuestion;
  }
  
  public function getFollowupQuestion()
  {
    return $this->followupQuestion;
  }
  
  public function setRefinedQuery($refinedQuery)
  {
    $this->refinedQuery = $refinedQuery;
  }
  
  public function getRefinedQuery()
  {
    return $this->refinedQuery;
  }
  
  public function setSuggestedAnswers($suggestedAnswers)
  {
    $this->suggestedAnswers = $suggestedAnswers;
  }
  
  public function getSuggestedAnswers()
  {
    return $this->suggestedAnswers;
  }
}


class_alias(GoogleCloudRetailV2SearchResponseConversationalSearchResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchResponseConversationalSearchResult');
