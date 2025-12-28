<?php


namespace Google\Service\Vision;

class TextDetectionParams extends \Google\Collection
{
  protected $collection_key = 'advancedOcrOptions';
  
  public $advancedOcrOptions;
  
  public $enableTextDetectionConfidenceScore;

  
  public function setAdvancedOcrOptions($advancedOcrOptions)
  {
    $this->advancedOcrOptions = $advancedOcrOptions;
  }
  
  public function getAdvancedOcrOptions()
  {
    return $this->advancedOcrOptions;
  }
  
  public function setEnableTextDetectionConfidenceScore($enableTextDetectionConfidenceScore)
  {
    $this->enableTextDetectionConfidenceScore = $enableTextDetectionConfidenceScore;
  }
  
  public function getEnableTextDetectionConfidenceScore()
  {
    return $this->enableTextDetectionConfidenceScore;
  }
}


class_alias(TextDetectionParams::class, 'Google_Service_Vision_TextDetectionParams');
