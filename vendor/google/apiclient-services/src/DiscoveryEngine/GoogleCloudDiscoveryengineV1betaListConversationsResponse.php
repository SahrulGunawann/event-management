<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaListConversationsResponse extends \Google\Collection
{
  protected $collection_key = 'conversations';
  protected $conversationsType = GoogleCloudDiscoveryengineV1betaConversation::class;
  protected $conversationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConversations($conversations)
  {
    $this->conversations = $conversations;
  }
  
  public function getConversations()
  {
    return $this->conversations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaListConversationsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaListConversationsResponse');
