<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegmentWordInfo extends \Google\Model
{
  
  public $confidence;
  
  public $endOffset;
  
  public $startOffset;
  
  public $word;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  
  public function setStartOffset($startOffset)
  {
    $this->startOffset = $startOffset;
  }
  
  public function getStartOffset()
  {
    return $this->startOffset;
  }
  
  public function setWord($word)
  {
    $this->word = $word;
  }
  
  public function getWord()
  {
    return $this->word;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegmentWordInfo::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegmentWordInfo');
