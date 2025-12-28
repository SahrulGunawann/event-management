<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictInstanceVideoActionRecognitionPredictionInstance extends \Google\Model
{
  
  public $content;
  
  public $mimeType;
  
  public $timeSegmentEnd;
  
  public $timeSegmentStart;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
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


class_alias(GoogleCloudAiplatformV1SchemaPredictInstanceVideoActionRecognitionPredictionInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictInstanceVideoActionRecognitionPredictionInstance');
