<?php


namespace Google\Service\YouTube;

class LiveChatMessageDeletedDetails extends \Google\Model
{
  
  public $deletedMessageId;

  
  public function setDeletedMessageId($deletedMessageId)
  {
    $this->deletedMessageId = $deletedMessageId;
  }
  
  public function getDeletedMessageId()
  {
    return $this->deletedMessageId;
  }
}


class_alias(LiveChatMessageDeletedDetails::class, 'Google_Service_YouTube_LiveChatMessageDeletedDetails');
