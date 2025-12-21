<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1GcsSource extends \Google\Model
{
  
  public $audioUri;
  
  public $transcriptUri;

  
  public function setAudioUri($audioUri)
  {
    $this->audioUri = $audioUri;
  }
  
  public function getAudioUri()
  {
    return $this->audioUri;
  }
  
  public function setTranscriptUri($transcriptUri)
  {
    $this->transcriptUri = $transcriptUri;
  }
  
  public function getTranscriptUri()
  {
    return $this->transcriptUri;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1GcsSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1GcsSource');
