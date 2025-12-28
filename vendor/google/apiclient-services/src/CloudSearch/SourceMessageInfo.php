<?php


namespace Google\Service\CloudSearch;

class SourceMessageInfo extends \Google\Model
{
  protected $messageIdType = MessageId::class;
  protected $messageIdDataType = '';
  
  public $messageType;

  
  public function setMessageId(MessageId $messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
}


class_alias(SourceMessageInfo::class, 'Google_Service_CloudSearch_SourceMessageInfo');
