<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageMediaContentResponseMediaObject extends \Google\Model
{
  
  public $contentUrl;
  
  public $description;
  protected $iconType = GoogleCloudDialogflowV2beta1IntentMessageImage::class;
  protected $iconDataType = '';
  protected $largeImageType = GoogleCloudDialogflowV2beta1IntentMessageImage::class;
  protected $largeImageDataType = '';
  
  public $name;

  
  public function setContentUrl($contentUrl)
  {
    $this->contentUrl = $contentUrl;
  }
  
  public function getContentUrl()
  {
    return $this->contentUrl;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIcon(GoogleCloudDialogflowV2beta1IntentMessageImage $icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setLargeImage(GoogleCloudDialogflowV2beta1IntentMessageImage $largeImage)
  {
    $this->largeImage = $largeImage;
  }
  
  public function getLargeImage()
  {
    return $this->largeImage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageMediaContentResponseMediaObject::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageMediaContentResponseMediaObject');
