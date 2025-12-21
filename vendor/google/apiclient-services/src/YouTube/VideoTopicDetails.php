<?php


namespace Google\Service\YouTube;

class VideoTopicDetails extends \Google\Collection
{
  protected $collection_key = 'topicIds';
  
  public $relevantTopicIds;
  
  public $topicCategories;
  
  public $topicIds;

  
  public function setRelevantTopicIds($relevantTopicIds)
  {
    $this->relevantTopicIds = $relevantTopicIds;
  }
  
  public function getRelevantTopicIds()
  {
    return $this->relevantTopicIds;
  }
  
  public function setTopicCategories($topicCategories)
  {
    $this->topicCategories = $topicCategories;
  }
  
  public function getTopicCategories()
  {
    return $this->topicCategories;
  }
  
  public function setTopicIds($topicIds)
  {
    $this->topicIds = $topicIds;
  }
  
  public function getTopicIds()
  {
    return $this->topicIds;
  }
}


class_alias(VideoTopicDetails::class, 'Google_Service_YouTube_VideoTopicDetails');
