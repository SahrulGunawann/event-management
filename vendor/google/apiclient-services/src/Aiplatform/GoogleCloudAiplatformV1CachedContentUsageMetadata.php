<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CachedContentUsageMetadata extends \Google\Model
{
  
  public $audioDurationSeconds;
  
  public $imageCount;
  
  public $textCount;
  
  public $totalTokenCount;
  
  public $videoDurationSeconds;

  
  public function setAudioDurationSeconds($audioDurationSeconds)
  {
    $this->audioDurationSeconds = $audioDurationSeconds;
  }
  
  public function getAudioDurationSeconds()
  {
    return $this->audioDurationSeconds;
  }
  
  public function setImageCount($imageCount)
  {
    $this->imageCount = $imageCount;
  }
  
  public function getImageCount()
  {
    return $this->imageCount;
  }
  
  public function setTextCount($textCount)
  {
    $this->textCount = $textCount;
  }
  
  public function getTextCount()
  {
    return $this->textCount;
  }
  
  public function setTotalTokenCount($totalTokenCount)
  {
    $this->totalTokenCount = $totalTokenCount;
  }
  
  public function getTotalTokenCount()
  {
    return $this->totalTokenCount;
  }
  
  public function setVideoDurationSeconds($videoDurationSeconds)
  {
    $this->videoDurationSeconds = $videoDurationSeconds;
  }
  
  public function getVideoDurationSeconds()
  {
    return $this->videoDurationSeconds;
  }
}


class_alias(GoogleCloudAiplatformV1CachedContentUsageMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CachedContentUsageMetadata');
