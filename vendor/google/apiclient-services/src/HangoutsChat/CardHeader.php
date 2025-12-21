<?php


namespace Google\Service\HangoutsChat;

class CardHeader extends \Google\Model
{
  public const IMAGE_STYLE_IMAGE_STYLE_UNSPECIFIED = 'IMAGE_STYLE_UNSPECIFIED';
  
  public const IMAGE_STYLE_IMAGE = 'IMAGE';
  
  public const IMAGE_STYLE_AVATAR = 'AVATAR';
  
  public $imageStyle;
  
  public $imageUrl;
  
  public $subtitle;
  
  public $title;

  
  public function setImageStyle($imageStyle)
  {
    $this->imageStyle = $imageStyle;
  }
  
  public function getImageStyle()
  {
    return $this->imageStyle;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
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


class_alias(CardHeader::class, 'Google_Service_HangoutsChat_CardHeader');
