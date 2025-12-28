<?php


namespace Google\Service\HangoutsChat;

class MessageBatchDeletedEventData extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $messagesType = MessageDeletedEventData::class;
  protected $messagesDataType = 'array';

  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
}


class_alias(MessageBatchDeletedEventData::class, 'Google_Service_HangoutsChat_MessageBatchDeletedEventData');
