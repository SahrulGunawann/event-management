<?php


namespace Google\Service\YouTube;

class LiveChatMessageRetractedDetails extends \Google\Model
{
  
  public $retractedMessageId;

  
  public function setRetractedMessageId($retractedMessageId)
  {
    $this->retractedMessageId = $retractedMessageId;
  }
  
  public function getRetractedMessageId()
  {
    return $this->retractedMessageId;
  }
}


class_alias(LiveChatMessageRetractedDetails::class, 'Google_Service_YouTube_LiveChatMessageRetractedDetails');
