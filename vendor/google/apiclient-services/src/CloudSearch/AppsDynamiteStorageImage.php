<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageImage extends \Google\Model
{
  
  public $altText;
  
  public $imageUrl;
  protected $onClickType = AppsDynamiteStorageOnClick::class;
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
  
  public function setOnClick(AppsDynamiteStorageOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(AppsDynamiteStorageImage::class, 'Google_Service_CloudSearch_AppsDynamiteStorageImage');
