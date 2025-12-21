<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageRbmCardContentRbmMedia extends \Google\Model
{
  
  public const HEIGHT_HEIGHT_UNSPECIFIED = 'HEIGHT_UNSPECIFIED';
  
  public const HEIGHT_SHORT = 'SHORT';
  
  public const HEIGHT_MEDIUM = 'MEDIUM';
  
  public const HEIGHT_TALL = 'TALL';
  
  public $fileUri;
  
  public $height;
  
  public $thumbnailUri;

  
  public function setFileUri($fileUri)
  {
    $this->fileUri = $fileUri;
  }
  
  public function getFileUri()
  {
    return $this->fileUri;
  }
  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setThumbnailUri($thumbnailUri)
  {
    $this->thumbnailUri = $thumbnailUri;
  }
  
  public function getThumbnailUri()
  {
    return $this->thumbnailUri;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageRbmCardContentRbmMedia::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageRbmCardContentRbmMedia');
