<?php


namespace Google\Service\Pubsub;

class PullResponse extends \Google\Collection
{
  protected $collection_key = 'receivedMessages';
  protected $receivedMessagesType = ReceivedMessage::class;
  protected $receivedMessagesDataType = 'array';

  
  public function setReceivedMessages($receivedMessages)
  {
    $this->receivedMessages = $receivedMessages;
  }
  
  public function getReceivedMessages()
  {
    return $this->receivedMessages;
  }
}


class_alias(PullResponse::class, 'Google_Service_Pubsub_PullResponse');
