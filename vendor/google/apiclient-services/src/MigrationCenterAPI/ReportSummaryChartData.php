<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryChartData extends \Google\Collection
{
  protected $collection_key = 'dataPoints';
  protected $dataPointsType = ReportSummaryChartDataDataPoint::class;
  protected $dataPointsDataType = 'array';

  
  public function setDataPoints($dataPoints)
  {
    $this->dataPoints = $dataPoints;
  }
  
  public function getDataPoints()
  {
    return $this->dataPoints;
  }
}


class_alias(ReportSummaryChartData::class, 'Google_Service_MigrationCenterAPI_ReportSummaryChartData');
