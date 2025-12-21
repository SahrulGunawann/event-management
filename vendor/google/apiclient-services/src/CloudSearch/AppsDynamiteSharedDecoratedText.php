<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedDecoratedText extends \Google\Model
{
  
  public $bottomLabel;
  protected $buttonType = AppsDynamiteSharedButton::class;
  protected $buttonDataType = '';
  public $button;
  protected $endIconType = AppsDynamiteSharedIcon::class;
  protected $endIconDataType = '';
  public $endIcon;
  protected $iconType = AppsDynamiteSharedIcon::class;
  protected $iconDataType = '';
  public $icon;
  protected $onClickType = AppsDynamiteSharedOnClick::class;
  protected $onClickDataType = '';
  public $onClick;
  protected $startIconType = AppsDynamiteSharedIcon::class;
  protected $startIconDataType = '';
  public $startIcon;
  protected $switchControlType = AppsDynamiteSharedDecoratedTextSwitchControl::class;
  protected $switchControlDataType = '';
  public $switchControl;
  
  public $text;
  
  public $topLabel;
  
  public $wrapText;

  
  public function setBottomLabel($bottomLabel)
  {
    $this->bottomLabel = $bottomLabel;
  }
  
  public function getBottomLabel()
  {
    return $this->bottomLabel;
  }
  
  public function setButton(AppsDynamiteSharedButton $button)
  {
    $this->button = $button;
  }
  
  public function getButton()
  {
    return $this->button;
  }
  
  public function setEndIcon(AppsDynamiteSharedIcon $endIcon)
  {
    $this->endIcon = $endIcon;
  }
  
  public function getEndIcon()
  {
    return $this->endIcon;
  }
  
  public function setIcon(AppsDynamiteSharedIcon $icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setOnClick(AppsDynamiteSharedOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setStartIcon(AppsDynamiteSharedIcon $startIcon)
  {
    $this->startIcon = $startIcon;
  }
  
  public function getStartIcon()
  {
    return $this->startIcon;
  }
  
  public function setSwitchControl(AppsDynamiteSharedDecoratedTextSwitchControl $switchControl)
  {
    $this->switchControl = $switchControl;
  }
  
  public function getSwitchControl()
  {
    return $this->switchControl;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTopLabel($topLabel)
  {
    $this->topLabel = $topLabel;
  }
  
  public function getTopLabel()
  {
    return $this->topLabel;
  }
  
  public function setWrapText($wrapText)
  {
    $this->wrapText = $wrapText;
  }
  
  public function getWrapText()
  {
    return $this->wrapText;
  }
}


class_alias(AppsDynamiteSharedDecoratedText::class, 'Google_Service_CloudSearch_AppsDynamiteSharedDecoratedText');
