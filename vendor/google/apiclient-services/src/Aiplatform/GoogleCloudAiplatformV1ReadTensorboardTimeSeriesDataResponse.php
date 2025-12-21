<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadTensorboardTimeSeriesDataResponse extends \Google\Model
{
  protected $timeSeriesDataType = GoogleCloudAiplatformV1TimeSeriesData::class;
  protected $timeSeriesDataDataType = '';

  
  public function setTimeSeriesData(GoogleCloudAiplatformV1TimeSeriesData $timeSeriesData)
  {
    $this->timeSeriesData = $timeSeriesData;
  }
  
  public function getTimeSeriesData()
  {
    return $this->timeSeriesData;
  }
}


class_alias(GoogleCloudAiplatformV1ReadTensorboardTimeSeriesDataResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadTensorboardTimeSeriesDataResponse');
