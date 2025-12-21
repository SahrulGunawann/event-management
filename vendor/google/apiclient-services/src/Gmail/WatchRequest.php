<?php


namespace Google\Service\Gmail;

class WatchRequest extends \Google\Collection
{
  
  public const LABEL_FILTER_ACTION_include = 'include';
  
  public const LABEL_FILTER_ACTION_exclude = 'exclude';
  
  public const LABEL_FILTER_BEHAVIOR_include = 'include';
  
  public const LABEL_FILTER_BEHAVIOR_exclude = 'exclude';
  protected $collection_key = 'labelIds';
  
  public $labelFilterAction;
  
  public $labelFilterBehavior;
  
  public $labelIds;
  
  public $topicName;

  
  public function setLabelFilterAction($labelFilterAction)
  {
    $this->labelFilterAction = $labelFilterAction;
  }
  
  public function getLabelFilterAction()
  {
    return $this->labelFilterAction;
  }
  
  public function setLabelFilterBehavior($labelFilterBehavior)
  {
    $this->labelFilterBehavior = $labelFilterBehavior;
  }
  
  public function getLabelFilterBehavior()
  {
    return $this->labelFilterBehavior;
  }
  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setTopicName($topicName)
  {
    $this->topicName = $topicName;
  }
  
  public function getTopicName()
  {
    return $this->topicName;
  }
}


class_alias(WatchRequest::class, 'Google_Service_Gmail_WatchRequest');
