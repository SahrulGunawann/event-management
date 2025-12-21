<?php


namespace Google\Service\DriveActivity;

class DriveActivity extends \Google\Collection
{
  protected $collection_key = 'targets';
  protected $actionsType = Action::class;
  protected $actionsDataType = 'array';
  protected $actorsType = Actor::class;
  protected $actorsDataType = 'array';
  protected $primaryActionDetailType = ActionDetail::class;
  protected $primaryActionDetailDataType = '';
  protected $targetsType = Target::class;
  protected $targetsDataType = 'array';
  protected $timeRangeType = TimeRange::class;
  protected $timeRangeDataType = '';
  
  public $timestamp;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setActors($actors)
  {
    $this->actors = $actors;
  }
  
  public function getActors()
  {
    return $this->actors;
  }
  
  public function setPrimaryActionDetail(ActionDetail $primaryActionDetail)
  {
    $this->primaryActionDetail = $primaryActionDetail;
  }
  
  public function getPrimaryActionDetail()
  {
    return $this->primaryActionDetail;
  }
  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
  }
  
  public function setTimeRange(TimeRange $timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(DriveActivity::class, 'Google_Service_DriveActivity_DriveActivity');
