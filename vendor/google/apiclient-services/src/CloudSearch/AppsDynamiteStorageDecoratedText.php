<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageDecoratedText extends \Google\Model
{
  
  public $bottomLabel;
  protected $buttonType = AppsDynamiteStorageButton::class;
  protected $buttonDataType = '';
  protected $endIconType = AppsDynamiteStorageIcon::class;
  protected $endIconDataType = '';
  protected $iconType = AppsDynamiteStorageIcon::class;
  protected $iconDataType = '';
  protected $onClickType = AppsDynamiteStorageOnClick::class;
  protected $onClickDataType = '';
  protected $startIconType = AppsDynamiteStorageIcon::class;
  protected $startIconDataType = '';
  protected $switchControlType = AppsDynamiteStorageDecoratedTextSwitchControl::class;
  protected $switchControlDataType = '';
  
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
  
  public function setButton(AppsDynamiteStorageButton $button)
  {
    $this->button = $button;
  }
  
  public function getButton()
  {
    return $this->button;
  }
  
  public function setEndIcon(AppsDynamiteStorageIcon $endIcon)
  {
    $this->endIcon = $endIcon;
  }
  
  public function getEndIcon()
  {
    return $this->endIcon;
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
  
  public function setStartIcon(AppsDynamiteStorageIcon $startIcon)
  {
    $this->startIcon = $startIcon;
  }
  
  public function getStartIcon()
  {
    return $this->startIcon;
  }
  
  public function setSwitchControl(AppsDynamiteStorageDecoratedTextSwitchControl $switchControl)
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


class_alias(AppsDynamiteStorageDecoratedText::class, 'Google_Service_CloudSearch_AppsDynamiteStorageDecoratedText');
