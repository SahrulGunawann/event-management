<?php


namespace Google\Service\Classroom;

class GradingPeriodSettings extends \Google\Collection
{
  protected $collection_key = 'gradingPeriods';
  
  public $applyToExistingCoursework;
  protected $gradingPeriodsType = GradingPeriod::class;
  protected $gradingPeriodsDataType = 'array';

  
  public function setApplyToExistingCoursework($applyToExistingCoursework)
  {
    $this->applyToExistingCoursework = $applyToExistingCoursework;
  }
  
  public function getApplyToExistingCoursework()
  {
    return $this->applyToExistingCoursework;
  }
  
  public function setGradingPeriods($gradingPeriods)
  {
    $this->gradingPeriods = $gradingPeriods;
  }
  
  public function getGradingPeriods()
  {
    return $this->gradingPeriods;
  }
}


class_alias(GradingPeriodSettings::class, 'Google_Service_Classroom_GradingPeriodSettings');
