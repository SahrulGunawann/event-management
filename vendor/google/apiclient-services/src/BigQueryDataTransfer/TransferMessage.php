<?php


namespace Google\Service\BigQueryDataTransfer;

class TransferMessage extends \Google\Model
{
  
  public const SEVERITY_MESSAGE_SEVERITY_UNSPECIFIED = 'MESSAGE_SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public $messageText;
  
  public $messageTime;
  
  public $severity;

  
  public function setMessageText($messageText)
  {
    $this->messageText = $messageText;
  }
  
  public function getMessageText()
  {
    return $this->messageText;
  }
  
  public function setMessageTime($messageTime)
  {
    $this->messageTime = $messageTime;
  }
  
  public function getMessageTime()
  {
    return $this->messageTime;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(TransferMessage::class, 'Google_Service_BigQueryDataTransfer_TransferMessage');
