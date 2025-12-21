<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainAnnotationBoundary extends \Google\Model
{
  
  public $transcriptIndex;
  
  public $wordIndex;

  
  public function setTranscriptIndex($transcriptIndex)
  {
    $this->transcriptIndex = $transcriptIndex;
  }
  
  public function getTranscriptIndex()
  {
    return $this->transcriptIndex;
  }
  
  public function setWordIndex($wordIndex)
  {
    $this->wordIndex = $wordIndex;
  }
  
  public function getWordIndex()
  {
    return $this->wordIndex;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainAnnotationBoundary::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainAnnotationBoundary');
