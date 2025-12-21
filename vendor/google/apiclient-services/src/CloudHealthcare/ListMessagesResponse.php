<?php


namespace Google\Service\CloudHealthcare;

class ListMessagesResponse extends \Google\Collection
{
  protected $collection_key = 'hl7V2Messages';
  protected $hl7V2MessagesType = Message::class;
  protected $hl7V2MessagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setHl7V2Messages($hl7V2Messages)
  {
    $this->hl7V2Messages = $hl7V2Messages;
  }
  
  public function getHl7V2Messages()
  {
    return $this->hl7V2Messages;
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


class_alias(ListMessagesResponse::class, 'Google_Service_CloudHealthcare_ListMessagesResponse');
