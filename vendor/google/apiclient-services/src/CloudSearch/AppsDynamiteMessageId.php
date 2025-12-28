<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMessageId extends \Google\Model
{
  
  public $messageId;
  protected $parentIdType = AppsDynamiteMessageParentId::class;
  protected $parentIdDataType = '';

  
  public function setMessageId($messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
  
  public function setParentId(AppsDynamiteMessageParentId $parentId)
  {
    $this->parentId = $parentId;
  }
  
  public function getParentId()
  {
    return $this->parentId;
  }
}


class_alias(AppsDynamiteMessageId::class, 'Google_Service_CloudSearch_AppsDynamiteMessageId');
