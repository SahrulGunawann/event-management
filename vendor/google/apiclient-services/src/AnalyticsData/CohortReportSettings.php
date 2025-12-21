<?php


namespace Google\Service\AnalyticsData;

class CohortReportSettings extends \Google\Model
{
  
  public $accumulate;

  
  public function setAccumulate($accumulate)
  {
    $this->accumulate = $accumulate;
  }
  
  public function getAccumulate()
  {
    return $this->accumulate;
  }
}


class_alias(CohortReportSettings::class, 'Google_Service_AnalyticsData_CohortReportSettings');
