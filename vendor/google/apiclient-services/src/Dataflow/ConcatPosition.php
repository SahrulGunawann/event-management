<?php


namespace Google\Service\Dataflow;

class ConcatPosition extends \Google\Model
{
  
  public $index;
  protected $positionType = Position::class;
  protected $positionDataType = '';

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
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


class_alias(ConcatPosition::class, 'Google_Service_Dataflow_ConcatPosition');
