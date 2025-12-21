<?php


namespace Google\Service\CloudSearch;

class MessageParentId extends \Google\Model
{
  protected $topicIdType = TopicId::class;
  protected $topicIdDataType = '';

  
  public function setTopicId(TopicId $topicId)
  {
    $this->topicId = $topicId;
  }
  
  public function getTopicId()
  {
    return $this->topicId;
  }
}


class_alias(MessageParentId::class, 'Google_Service_CloudSearch_MessageParentId');
