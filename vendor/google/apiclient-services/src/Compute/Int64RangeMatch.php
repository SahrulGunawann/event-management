<?php


namespace Google\Service\Compute;

class Int64RangeMatch extends \Google\Model
{
  
  public $rangeEnd;
  
  public $rangeStart;

  
  public function setRangeEnd($rangeEnd)
  {
    $this->rangeEnd = $rangeEnd;
  }
  
  public function getRangeEnd()
  {
    return $this->rangeEnd;
  }
  
  public function setRangeStart($rangeStart)
  {
    $this->rangeStart = $rangeStart;
  }
  
  public function getRangeStart()
  {
    return $this->rangeStart;
  }
}


class_alias(Int64RangeMatch::class, 'Google_Service_Compute_Int64RangeMatch');
