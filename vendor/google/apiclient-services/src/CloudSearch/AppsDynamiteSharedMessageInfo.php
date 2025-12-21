<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedMessageInfo extends \Google\Model
{
  protected $messageIdType = MessageId::class;
  protected $messageIdDataType = '';
  
  public $messageType;
  
  public $topicReadTimeUsec;

  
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
  
  public function setTopicReadTimeUsec($topicReadTimeUsec)
  {
    $this->topicReadTimeUsec = $topicReadTimeUsec;
  }
  
  public function getTopicReadTimeUsec()
  {
    return $this->topicReadTimeUsec;
  }
}


class_alias(AppsDynamiteSharedMessageInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedMessageInfo');
