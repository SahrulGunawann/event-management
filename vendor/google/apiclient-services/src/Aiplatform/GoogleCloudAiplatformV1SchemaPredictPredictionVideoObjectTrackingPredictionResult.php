<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionVideoObjectTrackingPredictionResult extends \Google\Collection
{
  protected $collection_key = 'frames';
  
  public $confidence;
  
  public $displayName;
  protected $framesType = GoogleCloudAiplatformV1SchemaPredictPredictionVideoObjectTrackingPredictionResultFrame::class;
  protected $framesDataType = 'array';
  
  public $id;
  
  public $timeSegmentEnd;
  
  public $timeSegmentStart;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFrames($frames)
  {
    $this->frames = $frames;
  }
  
  public function getFrames()
  {
    return $this->frames;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setTimeSegmentEnd($timeSegmentEnd)
  {
    $this->timeSegmentEnd = $timeSegmentEnd;
  }
  
  public function getTimeSegmentEnd()
  {
    return $this->timeSegmentEnd;
  }
  
  public function setTimeSegmentStart($timeSegmentStart)
  {
    $this->timeSegmentStart = $timeSegmentStart;
  }
  
  public function getTimeSegmentStart()
  {
    return $this->timeSegmentStart;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionVideoObjectTrackingPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionVideoObjectTrackingPredictionResult');
