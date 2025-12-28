<?php


namespace Google\Service\Dataflow;

class ApproximateProgress extends \Google\Model
{
  
  public $percentComplete;
  protected $positionType = Position::class;
  protected $positionDataType = '';
  
  public $remainingTime;

  
  public function setPercentComplete($percentComplete)
  {
    $this->percentComplete = $percentComplete;
  }
  
  public function getPercentComplete()
  {
    return $this->percentComplete;
  }
  
  public function setPosition(Position $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setRemainingTime($remainingTime)
  {
    $this->remainingTime = $remainingTime;
  }
  
  public function getRemainingTime()
  {
    return $this->remainingTime;
  }
}


class_alias(ApproximateProgress::class, 'Google_Service_Dataflow_ApproximateProgress');
