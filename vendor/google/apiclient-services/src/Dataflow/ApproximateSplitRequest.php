<?php


namespace Google\Service\Dataflow;

class ApproximateSplitRequest extends \Google\Model
{
  
  public $fractionConsumed;
  
  public $fractionOfRemainder;
  protected $positionType = Position::class;
  protected $positionDataType = '';

  public function setFractionConsumed($fractionConsumed)
  {
    $this->fractionConsumed = $fractionConsumed;
  }
  public function getFractionConsumed()
  {
    return $this->fractionConsumed;
  }
  public function setFractionOfRemainder($fractionOfRemainder)
  {
    $this->fractionOfRemainder = $fractionOfRemainder;
  }
  public function getFractionOfRemainder()
  {
    return $this->fractionOfRemainder;
  }
  
  public function setPosition(Position $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
}


class_alias(ApproximateSplitRequest::class, 'Google_Service_Dataflow_ApproximateSplitRequest');
