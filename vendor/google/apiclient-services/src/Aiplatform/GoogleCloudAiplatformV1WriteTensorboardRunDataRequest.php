<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1WriteTensorboardRunDataRequest extends \Google\Collection
{
  protected $collection_key = 'timeSeriesData';
  
  public $tensorboardRun;
  protected $timeSeriesDataType = GoogleCloudAiplatformV1TimeSeriesData::class;
  protected $timeSeriesDataDataType = 'array';

  
  public function setTensorboardRun($tensorboardRun)
  {
    $this->tensorboardRun = $tensorboardRun;
  }
  
  public function getTensorboardRun()
  {
    return $this->tensorboardRun;
  }
  
  public function setTimeSeriesData($timeSeriesData)
  {
    $this->timeSeriesData = $timeSeriesData;
  }
  
  public function getTimeSeriesData()
  {
    return $this->timeSeriesData;
  }
}


class_alias(GoogleCloudAiplatformV1WriteTensorboardRunDataRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1WriteTensorboardRunDataRequest');
