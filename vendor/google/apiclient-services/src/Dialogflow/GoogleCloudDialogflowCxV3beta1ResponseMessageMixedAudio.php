<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ResponseMessageMixedAudio extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $segmentsType = GoogleCloudDialogflowCxV3beta1ResponseMessageMixedAudioSegment::class;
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


class_alias(GoogleCloudDialogflowCxV3beta1ResponseMessageMixedAudio::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ResponseMessageMixedAudio');
