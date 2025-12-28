<?php


namespace Google\Service\CloudSearch;

class TopicId extends \Google\Model
{
  protected $groupIdType = GroupId::class;
  protected $groupIdDataType = '';
  
  public $topicId;

  
  public function setGroupId(GroupId $groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setTopicId($topicId)
  {
    $this->topicId = $topicId;
  }
  
  public function getTopicId()
  {
    return $this->topicId;
  }
}


class_alias(TopicId::class, 'Google_Service_CloudSearch_TopicId');
