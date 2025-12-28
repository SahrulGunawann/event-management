<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1TimeSpan extends \Google\Model
{
  
  public $endTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1TimeSpan::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1TimeSpan');
