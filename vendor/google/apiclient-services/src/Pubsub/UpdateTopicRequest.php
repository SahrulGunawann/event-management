<?php


namespace Google\Service\Pubsub;

class UpdateTopicRequest extends \Google\Model
{
  protected $topicType = Topic::class;
  protected $topicDataType = '';
  
  public $updateMask;

  
  public function setTopic(Topic $topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateTopicRequest::class, 'Google_Service_Pubsub_UpdateTopicRequest');
