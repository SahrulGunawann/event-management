<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1ContextualAddOnMarkupCardCardHeader extends \Google\Model
{
  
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


class_alias(GoogleChatV1ContextualAddOnMarkupCardCardHeader::class, 'Google_Service_CloudSearch_GoogleChatV1ContextualAddOnMarkupCardCardHeader');
