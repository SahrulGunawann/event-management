<?php


namespace Google\Service\DisplayVideo;

class CounterEvent extends \Google\Model
{
  
  public $name;
  
  public $reportingName;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReportingName($reportingName)
  {
    $this->reportingName = $reportingName;
  }
  
  public function getReportingName()
  {
    return $this->reportingName;
  }
}


class_alias(CounterEvent::class, 'Google_Service_DisplayVideo_CounterEvent');
