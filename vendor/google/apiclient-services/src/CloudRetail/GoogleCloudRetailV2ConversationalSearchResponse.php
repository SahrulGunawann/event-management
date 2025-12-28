<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchResponse extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STREAMING = 'STREAMING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  protected $collection_key = 'userQueryTypes';
  
  public $conversationId;
  protected $conversationalFilteringResultType = GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResult::class;
  protected $conversationalFilteringResultDataType = '';
  
  public $conversationalTextResponse;
  protected $followupQuestionType = GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestion::class;
  protected $followupQuestionDataType = '';
  protected $refinedSearchType = GoogleCloudRetailV2ConversationalSearchResponseRefinedSearch::class;
  protected $refinedSearchDataType = 'array';
  
  public $state;
  
  public $userQueryTypes;

  
  public function setConversationId($conversationId)
  {
    $this->conversationId = $conversationId;
  }
  
  public function getConversationId()
  {
    return $this->conversationId;
  }
  
  public function setConversationalFilteringResult(GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResult $conversationalFilteringResult)
  {
    $this->conversationalFilteringResult = $conversationalFilteringResult;
  }
  
  public function getConversationalFilteringResult()
  {
    return $this->conversationalFilteringResult;
  }
  
  public function setConversationalTextResponse($conversationalTextResponse)
  {
    $this->conversationalTextResponse = $conversationalTextResponse;
  }
  
  public function getConversationalTextResponse()
  {
    return $this->conversationalTextResponse;
  }
  
  public function setFollowupQuestion(GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestion $followupQuestion)
  {
    $this->followupQuestion = $followupQuestion;
  }
  
  public function getFollowupQuestion()
  {
    return $this->followupQuestion;
  }
  
  public function setRefinedSearch($refinedSearch)
  {
    $this->refinedSearch = $refinedSearch;
  }
  
  public function getRefinedSearch()
  {
    return $this->refinedSearch;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUserQueryTypes($userQueryTypes)
  {
    $this->userQueryTypes = $userQueryTypes;
  }
  
  public function getUserQueryTypes()
  {
    return $this->userQueryTypes;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchResponse');
