<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TensorboardTimeSeriesMetadata extends \Google\Model
{
  
  public $maxBlobSequenceLength;
  
  public $maxStep;
  
  public $maxWallTime;

  
  public function setMaxBlobSequenceLength($maxBlobSequenceLength)
  {
    $this->maxBlobSequenceLength = $maxBlobSequenceLength;
  }
  
  public function getMaxBlobSequenceLength()
  {
    return $this->maxBlobSequenceLength;
  }
  
  public function setMaxStep($maxStep)
  {
    $this->maxStep = $maxStep;
  }
  
  public function getMaxStep()
  {
    return $this->maxStep;
  }
  
  public function setMaxWallTime($maxWallTime)
  {
    $this->maxWallTime = $maxWallTime;
  }
  
  public function getMaxWallTime()
  {
    return $this->maxWallTime;
  }
}


class_alias(GoogleCloudAiplatformV1TensorboardTimeSeriesMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TensorboardTimeSeriesMetadata');
