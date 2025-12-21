<?php


namespace Google\Service\AnalyticsData;

class CohortSpec extends \Google\Collection
{
  protected $collection_key = 'cohorts';
  protected $cohortReportSettingsType = CohortReportSettings::class;
  protected $cohortReportSettingsDataType = '';
  protected $cohortsType = Cohort::class;
  protected $cohortsDataType = 'array';
  protected $cohortsRangeType = CohortsRange::class;
  protected $cohortsRangeDataType = '';

  
  public function setCohortReportSettings(CohortReportSettings $cohortReportSettings)
  {
    $this->cohortReportSettings = $cohortReportSettings;
  }
  
  public function getCohortReportSettings()
  {
    return $this->cohortReportSettings;
  }
  
  public function setCohorts($cohorts)
  {
    $this->cohorts = $cohorts;
  }
  
  public function getCohorts()
  {
    return $this->cohorts;
  }
  
  public function setCohortsRange(CohortsRange $cohortsRange)
  {
    $this->cohortsRange = $cohortsRange;
  }
  
  public function getCohortsRange()
  {
    return $this->cohortsRange;
  }
}


class_alias(CohortSpec::class, 'Google_Service_AnalyticsData_CohortSpec');
