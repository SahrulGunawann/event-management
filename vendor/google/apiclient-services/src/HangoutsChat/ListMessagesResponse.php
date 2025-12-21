<?php


namespace Google\Service\HangoutsChat;

class ListMessagesResponse extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $messagesType = Message::class;
  protected $messagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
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


class_alias(ListMessagesResponse::class, 'Google_Service_HangoutsChat_ListMessagesResponse');
