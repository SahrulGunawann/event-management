<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchReadTensorboardTimeSeriesDataResponse extends \Google\Collection
{
  protected $collection_key = 'timeSeriesData';
  protected $timeSeriesDataType = GoogleCloudAiplatformV1TimeSeriesData::class;
  protected $timeSeriesDataDataType = 'array';

  
  public function setTimeSeriesData($timeSeriesData)
  {
    $this->timeSeriesData = $timeSeriesData;
  }
  
  public function getTimeSeriesData()
  {
    return $this->timeSeriesData;
  }
}


class_alias(GoogleCloudAiplatformV1BatchReadTensorboardTimeSeriesDataResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchReadTensorboardTimeSeriesDataResponse');
