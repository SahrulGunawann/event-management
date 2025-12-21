<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaConverseConversationResponse extends \Google\Collection
{
  protected $collection_key = 'searchResults';
  protected $conversationType = GoogleCloudDiscoveryengineV1betaConversation::class;
  protected $conversationDataType = '';
  
  public $relatedQuestions;
  protected $replyType = GoogleCloudDiscoveryengineV1betaReply::class;
  protected $replyDataType = '';
  protected $searchResultsType = GoogleCloudDiscoveryengineV1betaSearchResponseSearchResult::class;
  protected $searchResultsDataType = 'array';

  
  public function setConversation(GoogleCloudDiscoveryengineV1betaConversation $conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setRelatedQuestions($relatedQuestions)
  {
    $this->relatedQuestions = $relatedQuestions;
  }
  
  public function getRelatedQuestions()
  {
    return $this->relatedQuestions;
  }
  
  public function setReply(GoogleCloudDiscoveryengineV1betaReply $reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
  
  public function setSearchResults($searchResults)
  {
    $this->searchResults = $searchResults;
  }
  
  public function getSearchResults()
  {
    return $this->searchResults;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaConverseConversationResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaConverseConversationResponse');
