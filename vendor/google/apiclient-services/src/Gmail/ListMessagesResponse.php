<?php


namespace Google\Service\Gmail;

class ListMessagesResponse extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $messagesType = Message::class;
  protected $messagesDataType = 'array';
  
  public $nextPageToken;
  
  public $resultSizeEstimate;

  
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
  
  public function setResultSizeEstimate($resultSizeEstimate)
  {
    $this->resultSizeEstimate = $resultSizeEstimate;
  }
  
  public function getResultSizeEstimate()
  {
    return $this->resultSizeEstimate;
  }
}


class_alias(ListMessagesResponse::class, 'Google_Service_Gmail_ListMessagesResponse');
