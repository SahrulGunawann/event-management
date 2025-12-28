<?php


namespace Google\Service\ChromeUXReport;

class TimeseriesBin extends \Google\Collection
{
  protected $collection_key = 'densities';
  
  public $densities;
  
  public $end;
  
  public $start;

  public function setDensities($densities)
  {
    $this->densities = $densities;
  }
  public function getDensities()
  {
    return $this->densities;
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


class_alias(TimeseriesBin::class, 'Google_Service_ChromeUXReport_TimeseriesBin');
