<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListConversationsResponse extends \Google\Collection
{
  protected $collection_key = 'conversations';
  protected $conversationsType = GoogleCloudContactcenterinsightsV1Conversation::class;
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


class_alias(GoogleCloudContactcenterinsightsV1ListConversationsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListConversationsResponse');
