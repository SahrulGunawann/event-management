<?php


namespace Google\Service\PolicyAnalyzer;

class GoogleCloudPolicyanalyzerV1ObservationPeriod extends \Google\Model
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


class_alias(GoogleCloudPolicyanalyzerV1ObservationPeriod::class, 'Google_Service_PolicyAnalyzer_GoogleCloudPolicyanalyzerV1ObservationPeriod');
