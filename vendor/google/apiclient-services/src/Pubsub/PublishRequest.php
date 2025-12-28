<?php


namespace Google\Service\Pubsub;

class PublishRequest extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $messagesType = PubsubMessage::class;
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


class_alias(PublishRequest::class, 'Google_Service_Pubsub_PublishRequest');
