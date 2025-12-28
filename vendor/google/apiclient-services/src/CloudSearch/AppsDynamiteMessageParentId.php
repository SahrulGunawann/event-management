<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMessageParentId extends \Google\Model
{
  protected $topicIdType = AppsDynamiteTopicId::class;
  protected $topicIdDataType = '';

  
  public function setTopicId(AppsDynamiteTopicId $topicId)
  {
    $this->topicId = $topicId;
  }
  
  public function getTopicId()
  {
    return $this->topicId;
  }
}


class_alias(AppsDynamiteMessageParentId::class, 'Google_Service_CloudSearch_AppsDynamiteMessageParentId');
