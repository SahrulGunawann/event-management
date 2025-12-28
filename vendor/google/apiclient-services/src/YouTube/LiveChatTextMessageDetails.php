<?php


namespace Google\Service\YouTube;

class LiveChatTextMessageDetails extends \Google\Model
{
  
  public $messageText;

  
  public function setMessageText($messageText)
  {
    $this->messageText = $messageText;
  }
  
  public function getMessageText()
  {
    return $this->messageText;
  }
}


class_alias(LiveChatTextMessageDetails::class, 'Google_Service_YouTube_LiveChatTextMessageDetails');
