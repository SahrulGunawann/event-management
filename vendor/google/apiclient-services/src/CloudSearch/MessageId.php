<?php


namespace Google\Service\CloudSearch;

class MessageId extends \Google\Model
{
  
  public $messageId;
  protected $parentIdType = MessageParentId::class;
  protected $parentIdDataType = '';

  
  public function setMessageId($messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
  
  public function setParentId(MessageParentId $parentId)
  {
    $this->parentId = $parentId;
  }
  
  public function getParentId()
  {
    return $this->parentId;
  }
}


class_alias(MessageId::class, 'Google_Service_CloudSearch_MessageId');
