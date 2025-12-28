<?php


namespace Google\Service\YouTube;

class ChannelTopicDetails extends \Google\Collection
{
  protected $collection_key = 'topicIds';
  
  public $topicCategories;
  
  public $topicIds;

  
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


class_alias(ChannelTopicDetails::class, 'Google_Service_YouTube_ChannelTopicDetails');
