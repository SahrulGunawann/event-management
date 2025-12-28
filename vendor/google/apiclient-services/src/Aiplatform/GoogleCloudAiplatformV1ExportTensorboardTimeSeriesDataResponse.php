<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportTensorboardTimeSeriesDataResponse extends \Google\Collection
{
  protected $collection_key = 'timeSeriesDataPoints';
  
  public $nextPageToken;
  protected $timeSeriesDataPointsType = GoogleCloudAiplatformV1TimeSeriesDataPoint::class;
  protected $timeSeriesDataPointsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTimeSeriesDataPoints($timeSeriesDataPoints)
  {
    $this->timeSeriesDataPoints = $timeSeriesDataPoints;
  }
  
  public function getTimeSeriesDataPoints()
  {
    return $this->timeSeriesDataPoints;
  }
}


class_alias(GoogleCloudAiplatformV1ExportTensorboardTimeSeriesDataResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportTensorboardTimeSeriesDataResponse');
