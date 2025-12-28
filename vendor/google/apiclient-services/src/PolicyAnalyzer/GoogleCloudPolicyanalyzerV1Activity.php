<?php


namespace Google\Service\PolicyAnalyzer;

class GoogleCloudPolicyanalyzerV1Activity extends \Google\Model
{
  
  public $activity;
  
  public $activityType;
  
  public $fullResourceName;
  protected $observationPeriodType = GoogleCloudPolicyanalyzerV1ObservationPeriod::class;
  protected $observationPeriodDataType = '';

  
  public function setActivity($activity)
  {
    $this->activity = $activity;
  }
  
  public function getActivity()
  {
    return $this->activity;
  }
  
  public function setActivityType($activityType)
  {
    $this->activityType = $activityType;
  }
  
  public function getActivityType()
  {
    return $this->activityType;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
  
  public function setObservationPeriod(GoogleCloudPolicyanalyzerV1ObservationPeriod $observationPeriod)
  {
    $this->observationPeriod = $observationPeriod;
  }
  
  public function getObservationPeriod()
  {
    return $this->observationPeriod;
  }
}


class_alias(GoogleCloudPolicyanalyzerV1Activity::class, 'Google_Service_PolicyAnalyzer_GoogleCloudPolicyanalyzerV1Activity');
