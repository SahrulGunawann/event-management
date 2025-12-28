<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreateTensorboardTimeSeriesRequest extends \Google\Model
{
  
  public $parent;
  protected $tensorboardTimeSeriesType = GoogleCloudAiplatformV1TensorboardTimeSeries::class;
  protected $tensorboardTimeSeriesDataType = '';
  
  public $tensorboardTimeSeriesId;

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setTensorboardTimeSeries(GoogleCloudAiplatformV1TensorboardTimeSeries $tensorboardTimeSeries)
  {
    $this->tensorboardTimeSeries = $tensorboardTimeSeries;
  }
  
  public function getTensorboardTimeSeries()
  {
    return $this->tensorboardTimeSeries;
  }
  
  public function setTensorboardTimeSeriesId($tensorboardTimeSeriesId)
  {
    $this->tensorboardTimeSeriesId = $tensorboardTimeSeriesId;
  }
  
  public function getTensorboardTimeSeriesId()
  {
    return $this->tensorboardTimeSeriesId;
  }
}


class_alias(GoogleCloudAiplatformV1CreateTensorboardTimeSeriesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreateTensorboardTimeSeriesRequest');
