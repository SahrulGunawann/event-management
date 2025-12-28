<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ConverseConversationResponse extends \Google\Collection
{
  protected $collection_key = 'searchResults';
  protected $conversationType = GoogleCloudDiscoveryengineV1Conversation::class;
  protected $conversationDataType = '';
  protected $replyType = GoogleCloudDiscoveryengineV1Reply::class;
  protected $replyDataType = '';
  protected $searchResultsType = GoogleCloudDiscoveryengineV1SearchResponseSearchResult::class;
  protected $searchResultsDataType = 'array';

  
  public function setConversation(GoogleCloudDiscoveryengineV1Conversation $conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setReply(GoogleCloudDiscoveryengineV1Reply $reply)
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


class_alias(GoogleCloudDiscoveryengineV1ConverseConversationResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ConverseConversationResponse');
