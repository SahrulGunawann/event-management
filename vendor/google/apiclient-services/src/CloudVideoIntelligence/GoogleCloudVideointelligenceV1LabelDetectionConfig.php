<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1LabelDetectionConfig extends \Google\Model
{
  
  public const LABEL_DETECTION_MODE_LABEL_DETECTION_MODE_UNSPECIFIED = 'LABEL_DETECTION_MODE_UNSPECIFIED';
  
  public const LABEL_DETECTION_MODE_SHOT_MODE = 'SHOT_MODE';
  
  public const LABEL_DETECTION_MODE_FRAME_MODE = 'FRAME_MODE';
  
  public const LABEL_DETECTION_MODE_SHOT_AND_FRAME_MODE = 'SHOT_AND_FRAME_MODE';
  
  public $frameConfidenceThreshold;
  
  public $labelDetectionMode;
  
  public $model;
  
  public $stationaryCamera;
  
  public $videoConfidenceThreshold;

  
  public function setFrameConfidenceThreshold($frameConfidenceThreshold)
  {
    $this->frameConfidenceThreshold = $frameConfidenceThreshold;
  }
  
  public function getFrameConfidenceThreshold()
  {
    return $this->frameConfidenceThreshold;
  }
  
  public function setLabelDetectionMode($labelDetectionMode)
  {
    $this->labelDetectionMode = $labelDetectionMode;
  }
  
  public function getLabelDetectionMode()
  {
    return $this->labelDetectionMode;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setStationaryCamera($stationaryCamera)
  {
    $this->stationaryCamera = $stationaryCamera;
  }
  
  public function getStationaryCamera()
  {
    return $this->stationaryCamera;
  }
  
  public function setVideoConfidenceThreshold($videoConfidenceThreshold)
  {
    $this->videoConfidenceThreshold = $videoConfidenceThreshold;
  }
  
  public function getVideoConfidenceThreshold()
  {
    return $this->videoConfidenceThreshold;
  }
}


class_alias(GoogleCloudVideointelligenceV1LabelDetectionConfig::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1LabelDetectionConfig');
