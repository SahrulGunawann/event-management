<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ResponseMessageMixedAudio extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $segmentsType = GoogleCloudDialogflowCxV3ResponseMessageMixedAudioSegment::class;
  protected $segmentsDataType = 'array';

  
  public function setSegments($segments)
  {
    $this->segments = $segments;
  }
  
  public function getSegments()
  {
    return $this->segments;
  }
}


class_alias(GoogleCloudDialogflowCxV3ResponseMessageMixedAudio::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ResponseMessageMixedAudio');
