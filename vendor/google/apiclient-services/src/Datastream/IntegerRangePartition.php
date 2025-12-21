<?php


namespace Google\Service\Datastream;

class IntegerRangePartition extends \Google\Model
{
  
  public $column;
  
  public $end;
  
  public $interval;
  
  public $start;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setInterval($interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(IntegerRangePartition::class, 'Google_Service_Datastream_IntegerRangePartition');
