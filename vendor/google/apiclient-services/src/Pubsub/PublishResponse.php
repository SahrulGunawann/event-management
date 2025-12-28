<?php


namespace Google\Service\Pubsub;

class PublishResponse extends \Google\Collection
{
  protected $collection_key = 'messageIds';
  
  public $messageIds;

  
  public function setMessageIds($messageIds)
  {
    $this->messageIds = $messageIds;
  }
  
  public function getMessageIds()
  {
    return $this->messageIds;
  }
}


class_alias(PublishResponse::class, 'Google_Service_Pubsub_PublishResponse');
