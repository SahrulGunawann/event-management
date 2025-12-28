<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageCardCardHeader extends \Google\Model
{
  
  public $imageAltText;
  
  public $imageType;
  
  public $imageUrl;
  
  public $subtitle;
  
  public $title;

  
  public function setImageAltText($imageAltText)
  {
    $this->imageAltText = $imageAltText;
  }
  
  public function getImageAltText()
  {
    return $this->imageAltText;
  }
  
  public function setImageType($imageType)
  {
    $this->imageType = $imageType;
  }
  
  public function getImageType()
  {
    return $this->imageType;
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


class_alias(AppsDynamiteStorageCardCardHeader::class, 'Google_Service_CloudSearch_AppsDynamiteStorageCardCardHeader');
