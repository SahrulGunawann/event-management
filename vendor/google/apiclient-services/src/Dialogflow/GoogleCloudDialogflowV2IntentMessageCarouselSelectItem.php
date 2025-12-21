<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageCarouselSelectItem extends \Google\Model
{
  
  public $description;
  protected $imageType = GoogleCloudDialogflowV2IntentMessageImage::class;
  protected $imageDataType = '';
  protected $infoType = GoogleCloudDialogflowV2IntentMessageSelectItemInfo::class;
  protected $infoDataType = '';
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setImage(GoogleCloudDialogflowV2IntentMessageImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setInfo(GoogleCloudDialogflowV2IntentMessageSelectItemInfo $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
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


class_alias(GoogleCloudDialogflowV2IntentMessageCarouselSelectItem::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageCarouselSelectItem');
