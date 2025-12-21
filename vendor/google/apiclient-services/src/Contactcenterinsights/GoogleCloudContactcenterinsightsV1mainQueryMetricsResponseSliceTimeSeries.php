<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceTimeSeries extends \Google\Collection
{
  protected $collection_key = 'dataPoints';
  protected $dataPointsType = GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceDataPoint::class;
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


class_alias(GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceTimeSeries::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSliceTimeSeries');
