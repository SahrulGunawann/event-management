<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpecExtractiveContentSpec extends \Google\Model
{
  
  public $maxExtractiveAnswerCount;
  
  public $maxExtractiveSegmentCount;
  
  public $numNextSegments;
  
  public $numPreviousSegments;
  
  public $returnExtractiveSegmentScore;

  
  public function setMaxExtractiveAnswerCount($maxExtractiveAnswerCount)
  {
    $this->maxExtractiveAnswerCount = $maxExtractiveAnswerCount;
  }
  
  public function getMaxExtractiveAnswerCount()
  {
    return $this->maxExtractiveAnswerCount;
  }
  
  public function setMaxExtractiveSegmentCount($maxExtractiveSegmentCount)
  {
    $this->maxExtractiveSegmentCount = $maxExtractiveSegmentCount;
  }
  
  public function getMaxExtractiveSegmentCount()
  {
    return $this->maxExtractiveSegmentCount;
  }
  
  public function setNumNextSegments($numNextSegments)
  {
    $this->numNextSegments = $numNextSegments;
  }
  
  public function getNumNextSegments()
  {
    return $this->numNextSegments;
  }
  
  public function setNumPreviousSegments($numPreviousSegments)
  {
    $this->numPreviousSegments = $numPreviousSegments;
  }
  
  public function getNumPreviousSegments()
  {
    return $this->numPreviousSegments;
  }
  
  public function setReturnExtractiveSegmentScore($returnExtractiveSegmentScore)
  {
    $this->returnExtractiveSegmentScore = $returnExtractiveSegmentScore;
  }
  
  public function getReturnExtractiveSegmentScore()
  {
    return $this->returnExtractiveSegmentScore;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpecExtractiveContentSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpecExtractiveContentSpec');
