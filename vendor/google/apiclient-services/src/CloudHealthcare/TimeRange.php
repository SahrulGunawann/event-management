<?php


namespace Google\Service\CloudHealthcare;

class TimeRange extends \Google\Model
{
  
  public $end;
  
  public $start;

  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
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


class_alias(TimeRange::class, 'Google_Service_CloudHealthcare_TimeRange');
