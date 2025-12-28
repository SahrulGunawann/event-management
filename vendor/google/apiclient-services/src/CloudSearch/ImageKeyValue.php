<?php


namespace Google\Service\CloudSearch;

class ImageKeyValue extends \Google\Model
{
  
  public $icon;
  
  public $iconUrl;
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';
  
  public $text;

  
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
  
  public function setOnClick(OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(ImageKeyValue::class, 'Google_Service_CloudSearch_ImageKeyValue');
