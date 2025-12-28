<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupImageButton extends \Google\Model
{
  
  public $icon;
  
  public $iconUrl;
  
  public $name;
  protected $onClickType = GoogleChatV1WidgetMarkupOnClick::class;
  protected $onClickDataType = '';

  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleChatV1WidgetMarkupImageButton::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupImageButton');
