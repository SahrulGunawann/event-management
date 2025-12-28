<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceTimeSeries extends \Google\Collection
{
  protected $collection_key = 'dataPoints';
  protected $dataPointsType = GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceDataPoint::class;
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceTimeSeries::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1QueryMetricsResponseSliceTimeSeries');
