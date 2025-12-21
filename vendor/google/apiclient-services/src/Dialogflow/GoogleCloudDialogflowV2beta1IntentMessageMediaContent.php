<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageMediaContent extends \Google\Collection
{
  
  public const MEDIA_TYPE_RESPONSE_MEDIA_TYPE_UNSPECIFIED = 'RESPONSE_MEDIA_TYPE_UNSPECIFIED';
  
  public const MEDIA_TYPE_AUDIO = 'AUDIO';
  protected $collection_key = 'mediaObjects';
  protected $mediaObjectsType = GoogleCloudDialogflowV2beta1IntentMessageMediaContentResponseMediaObject::class;
  protected $mediaObjectsDataType = 'array';
  
  public $mediaType;

  
  public function setMediaObjects($mediaObjects)
  {
    $this->mediaObjects = $mediaObjects;
  }
  
  public function getMediaObjects()
  {
    return $this->mediaObjects;
  }
  
  public function setMediaType($mediaType)
  {
    $this->mediaType = $mediaType;
  }
  
  public function getMediaType()
  {
    return $this->mediaType;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageMediaContent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageMediaContent');
