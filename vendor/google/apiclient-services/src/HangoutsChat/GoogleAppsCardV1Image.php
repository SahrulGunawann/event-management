<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Image extends \Google\Model
{
  
  public $altText;
  
  public $imageUrl;
  protected $onClickType = GoogleAppsCardV1OnClick::class;
  protected $onClickDataType = '';

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setOnClick(GoogleAppsCardV1OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(GoogleAppsCardV1Image::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Image');
