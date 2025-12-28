<?php


namespace Google\Service\HangoutsChat;

class MessageBatchUpdatedEventData extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $messagesType = MessageUpdatedEventData::class;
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


class_alias(MessageBatchUpdatedEventData::class, 'Google_Service_HangoutsChat_MessageBatchUpdatedEventData');
