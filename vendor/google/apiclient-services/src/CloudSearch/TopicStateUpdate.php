<?php


namespace Google\Service\CloudSearch;

class TopicStateUpdate extends \Google\Model
{
  protected $topicStateType = TopicState::class;
  protected $topicStateDataType = '';

  
  public function setTopicState(TopicState $topicState)
  {
    $this->topicState = $topicState;
  }
  
  public function getTopicState()
  {
    return $this->topicState;
  }
}


class_alias(TopicStateUpdate::class, 'Google_Service_CloudSearch_TopicStateUpdate');
