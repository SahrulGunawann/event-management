<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TimeSeriesDataPoint extends \Google\Model
{
  protected $blobsType = GoogleCloudAiplatformV1TensorboardBlobSequence::class;
  protected $blobsDataType = '';
  protected $scalarType = GoogleCloudAiplatformV1Scalar::class;
  protected $scalarDataType = '';
  
  public $step;
  protected $tensorType = GoogleCloudAiplatformV1TensorboardTensor::class;
  protected $tensorDataType = '';
  
  public $wallTime;

  
  public function setBlobs(GoogleCloudAiplatformV1TensorboardBlobSequence $blobs)
  {
    $this->blobs = $blobs;
  }
  
  public function getBlobs()
  {
    return $this->blobs;
  }
  
  public function setScalar(GoogleCloudAiplatformV1Scalar $scalar)
  {
    $this->scalar = $scalar;
  }
  
  public function getScalar()
  {
    return $this->scalar;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
  
  public function setTensor(GoogleCloudAiplatformV1TensorboardTensor $tensor)
  {
    $this->tensor = $tensor;
  }
  
  public function getTensor()
  {
    return $this->tensor;
  }
  
  public function setWallTime($wallTime)
  {
    $this->wallTime = $wallTime;
  }
  
  public function getWallTime()
  {
    return $this->wallTime;
  }
}


class_alias(GoogleCloudAiplatformV1TimeSeriesDataPoint::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TimeSeriesDataPoint');
