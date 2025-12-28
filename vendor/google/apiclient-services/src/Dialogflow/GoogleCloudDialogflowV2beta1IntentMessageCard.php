<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageCard extends \Google\Collection
{
  protected $collection_key = 'buttons';
  protected $buttonsType = GoogleCloudDialogflowV2beta1IntentMessageCardButton::class;
  protected $buttonsDataType = 'array';
  
  public $imageUri;
  
  public $subtitle;
  
  public $title;

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setSubtitle($subtitle)
  {
    $this->subtitle = $subtitle;
  }
  
  public function getSubtitle()
  {
    return $this->subtitle;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageCard::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageCard');
