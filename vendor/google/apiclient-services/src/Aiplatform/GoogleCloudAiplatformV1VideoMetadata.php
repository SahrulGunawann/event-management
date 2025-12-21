<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1VideoMetadata extends \Google\Model
{
  
  public $endOffset;
  
  public $fps;
  
  public $startOffset;

  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  public function setFps($fps)
  {
    $this->fps = $fps;
  }
  public function getFps()
  {
    return $this->fps;
  }
  
  public function setStartOffset($startOffset)
  {
    $this->startOffset = $startOffset;
  }
  
  public function getStartOffset()
  {
    return $this->startOffset;
  }
}


class_alias(GoogleCloudAiplatformV1VideoMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1VideoMetadata');
