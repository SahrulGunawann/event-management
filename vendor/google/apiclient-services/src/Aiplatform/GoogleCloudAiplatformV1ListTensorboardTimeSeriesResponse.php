<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListTensorboardTimeSeriesResponse extends \Google\Collection
{
  protected $collection_key = 'tensorboardTimeSeries';
  
  public $nextPageToken;
  protected $tensorboardTimeSeriesType = GoogleCloudAiplatformV1TensorboardTimeSeries::class;
  protected $tensorboardTimeSeriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTensorboardTimeSeries($tensorboardTimeSeries)
  {
    $this->tensorboardTimeSeries = $tensorboardTimeSeries;
  }
  
  public function getTensorboardTimeSeries()
  {
    return $this->tensorboardTimeSeries;
  }
}


class_alias(GoogleCloudAiplatformV1ListTensorboardTimeSeriesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListTensorboardTimeSeriesResponse');
