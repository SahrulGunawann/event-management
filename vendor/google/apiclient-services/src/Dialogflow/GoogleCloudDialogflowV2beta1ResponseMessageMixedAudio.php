<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ResponseMessageMixedAudio extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $segmentsType = GoogleCloudDialogflowV2beta1ResponseMessageMixedAudioSegment::class;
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


class_alias(GoogleCloudDialogflowV2beta1ResponseMessageMixedAudio::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ResponseMessageMixedAudio');
