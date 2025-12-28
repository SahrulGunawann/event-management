<?php


namespace Google\Service\ChromeUXReport;

class Bin extends \Google\Model
{
  
  public $density;
  
  public $end;
  
  public $start;

  
  public function setDensity($density)
  {
    $this->density = $density;
  }
  
  public function getDensity()
  {
    return $this->density;
  }
  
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


class_alias(Bin::class, 'Google_Service_ChromeUXReport_Bin');
