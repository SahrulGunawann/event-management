<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageButton extends \Google\Model
{
  
  public $altText;
  protected $colorType = Color::class;
  protected $colorDataType = '';
  
  public $disabled;
  protected $iconType = AppsDynamiteStorageIcon::class;
  protected $iconDataType = '';
  protected $onClickType = AppsDynamiteStorageOnClick::class;
  protected $onClickDataType = '';
  
  public $text;

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setIcon(AppsDynamiteStorageIcon $icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setOnClick(AppsDynamiteStorageOnClick $onClick)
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


class_alias(AppsDynamiteStorageButton::class, 'Google_Service_CloudSearch_AppsDynamiteStorageButton');
