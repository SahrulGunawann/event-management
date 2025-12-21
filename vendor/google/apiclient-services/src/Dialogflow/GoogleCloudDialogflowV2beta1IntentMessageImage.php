<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageImage extends \Google\Model
{
  
  public $accessibilityText;
  
  public $imageUri;

  
  public function setAccessibilityText($accessibilityText)
  {
    $this->accessibilityText = $accessibilityText;
  }
  
  public function getAccessibilityText()
  {
    return $this->accessibilityText;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageImage::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageImage');
