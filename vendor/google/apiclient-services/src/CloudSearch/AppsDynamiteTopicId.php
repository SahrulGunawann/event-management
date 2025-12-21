<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteTopicId extends \Google\Model
{
  protected $groupIdType = AppsDynamiteGroupId::class;
  protected $groupIdDataType = '';
  
  public $topicId;

  
  public function setGroupId(AppsDynamiteGroupId $groupId)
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


class_alias(AppsDynamiteTopicId::class, 'Google_Service_CloudSearch_AppsDynamiteTopicId');
