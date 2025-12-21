<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryUtilizationChartData extends \Google\Model
{
  
  public $free;
  
  public $used;

  
  public function setFree($free)
  {
    $this->free = $free;
  }
  
  public function getFree()
  {
    return $this->free;
  }
  
  public function setUsed($used)
  {
    $this->used = $used;
  }
  
  public function getUsed()
  {
    return $this->used;
  }
}


class_alias(ReportSummaryUtilizationChartData::class, 'Google_Service_MigrationCenterAPI_ReportSummaryUtilizationChartData');
