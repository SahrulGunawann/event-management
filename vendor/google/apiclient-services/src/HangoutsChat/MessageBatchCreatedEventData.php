<?php


namespace Google\Service\HangoutsChat;

class MessageBatchCreatedEventData extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $messagesType = MessageCreatedEventData::class;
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


class_alias(MessageBatchCreatedEventData::class, 'Google_Service_HangoutsChat_MessageBatchCreatedEventData');
