<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupImage extends \Google\Model
{
  public $aspectRatio;
  
  public $imageUrl;
  protected $onClickType = GoogleChatV1WidgetMarkupOnClick::class;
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
  
  public function setOnClick(GoogleChatV1WidgetMarkupOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(GoogleChatV1WidgetMarkupImage::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupImage');
