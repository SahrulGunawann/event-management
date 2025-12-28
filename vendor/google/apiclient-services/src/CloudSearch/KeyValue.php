<?php


namespace Google\Service\CloudSearch;

class KeyValue extends \Google\Model
{
  
  public $bottomLabel;
  protected $buttonType = Button::class;
  protected $buttonDataType = '';
  
  public $content;
  
  public $contentMultiline;
  protected $endIconType = IconImage::class;
  protected $endIconDataType = '';
  
  public $icon;
  
  public $iconAltText;
  
  public $iconUrl;
  
  public $imageStyle;
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';
  protected $startIconType = IconImage::class;
  protected $startIconDataType = '';
  protected $switchWidgetType = SwitchWidget::class;
  protected $switchWidgetDataType = '';
  
  public $topLabel;

  
  public function setBottomLabel($bottomLabel)
  {
    $this->bottomLabel = $bottomLabel;
  }
  
  public function getBottomLabel()
  {
    return $this->bottomLabel;
  }
  
  public function setButton(Button $button)
  {
    $this->button = $button;
  }
  
  public function getButton()
  {
    return $this->button;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setContentMultiline($contentMultiline)
  {
    $this->contentMultiline = $contentMultiline;
  }
  
  public function getContentMultiline()
  {
    return $this->contentMultiline;
  }
  
  public function setEndIcon(IconImage $endIcon)
  {
    $this->endIcon = $endIcon;
  }
  
  public function getEndIcon()
  {
    return $this->endIcon;
  }
  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setIconAltText($iconAltText)
  {
    $this->iconAltText = $iconAltText;
  }
  
  public function getIconAltText()
  {
    return $this->iconAltText;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setImageStyle($imageStyle)
  {
    $this->imageStyle = $imageStyle;
  }
  
  public function getImageStyle()
  {
    return $this->imageStyle;
  }
  
  public function setOnClick(OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setStartIcon(IconImage $startIcon)
  {
    $this->startIcon = $startIcon;
  }
  
  public function getStartIcon()
  {
    return $this->startIcon;
  }
  
  public function setSwitchWidget(SwitchWidget $switchWidget)
  {
    $this->switchWidget = $switchWidget;
  }
  
  public function getSwitchWidget()
  {
    return $this->switchWidget;
  }
  
  public function setTopLabel($topLabel)
  {
    $this->topLabel = $topLabel;
  }
  
  public function getTopLabel()
  {
    return $this->topLabel;
  }
}


class_alias(KeyValue::class, 'Google_Service_CloudSearch_KeyValue');
