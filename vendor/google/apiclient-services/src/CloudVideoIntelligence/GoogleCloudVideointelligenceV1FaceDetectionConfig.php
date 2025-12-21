<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1FaceDetectionConfig extends \Google\Model
{
  
  public $includeAttributes;
  
  public $includeBoundingBoxes;
  
  public $model;

  
  public function setIncludeAttributes($includeAttributes)
  {
    $this->includeAttributes = $includeAttributes;
  }
  
  public function getIncludeAttributes()
  {
    return $this->includeAttributes;
  }
  
  public function setIncludeBoundingBoxes($includeBoundingBoxes)
  {
    $this->includeBoundingBoxes = $includeBoundingBoxes;
  }
  
  public function getIncludeBoundingBoxes()
  {
    return $this->includeBoundingBoxes;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(GoogleCloudVideointelligenceV1FaceDetectionConfig::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1FaceDetectionConfig');
