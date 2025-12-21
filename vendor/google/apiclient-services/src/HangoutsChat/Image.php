<?php


namespace Google\Service\HangoutsChat;

class Image extends \Google\Model
{
  
  public $aspectRatio;
  
  public $imageUrl;
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';

  public function setAspectRatio($aspectRatio)
  {
    $this->aspectRatio = $aspectRatio;
  }
  public function getAspectRatio()
  {
    return $this->aspectRatio;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setOnClick(OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(Image::class, 'Google_Service_HangoutsChat_Image');
