<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchCreateTensorboardTimeSeriesResponse extends \Google\Collection
{
  protected $collection_key = 'tensorboardTimeSeries';
  protected $tensorboardTimeSeriesType = GoogleCloudAiplatformV1TensorboardTimeSeries::class;
  protected $tensorboardTimeSeriesDataType = 'array';

  
  public function setTensorboardTimeSeries($tensorboardTimeSeries)
  {
    $this->tensorboardTimeSeries = $tensorboardTimeSeries;
  }
  
  public function getTensorboardTimeSeries()
  {
    return $this->tensorboardTimeSeries;
  }
}


class_alias(GoogleCloudAiplatformV1BatchCreateTensorboardTimeSeriesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchCreateTensorboardTimeSeriesResponse');
