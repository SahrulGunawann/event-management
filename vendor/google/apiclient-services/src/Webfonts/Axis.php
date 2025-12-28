<?php


namespace Google\Service\Webfonts;

class Axis extends \Google\Model
{
  
  public $end;
  
  public $start;
  
  public $tag;

  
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
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(Axis::class, 'Google_Service_Webfonts_Axis');
