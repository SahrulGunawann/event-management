<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1DecoratedText extends \Google\Model
{
  
  public const START_ICON_VERTICAL_ALIGNMENT_VERTICAL_ALIGNMENT_UNSPECIFIED = 'VERTICAL_ALIGNMENT_UNSPECIFIED';
  
  public const START_ICON_VERTICAL_ALIGNMENT_TOP = 'TOP';
  
  public const START_ICON_VERTICAL_ALIGNMENT_MIDDLE = 'MIDDLE';
  
  public const START_ICON_VERTICAL_ALIGNMENT_BOTTOM = 'BOTTOM';
  
  public $bottomLabel;
  protected $bottomLabelTextType = GoogleAppsCardV1TextParagraph::class;
  protected $bottomLabelTextDataType = '';
  protected $buttonType = GoogleAppsCardV1Button::class;
  protected $buttonDataType = '';
  protected $contentTextType = GoogleAppsCardV1TextParagraph::class;
  protected $contentTextDataType = '';
  protected $endIconType = GoogleAppsCardV1Icon::class;
  protected $endIconDataType = '';
  protected $iconType = GoogleAppsCardV1Icon::class;
  protected $iconDataType = '';
  protected $onClickType = GoogleAppsCardV1OnClick::class;
  protected $onClickDataType = '';
  protected $startIconType = GoogleAppsCardV1Icon::class;
  protected $startIconDataType = '';
  
  public $startIconVerticalAlignment;
  protected $switchControlType = GoogleAppsCardV1SwitchControl::class;
  protected $switchControlDataType = '';
  
  public $text;
  
  public $topLabel;
  protected $topLabelTextType = GoogleAppsCardV1TextParagraph::class;
  protected $topLabelTextDataType = '';
  
  public $wrapText;

  
  public function setBottomLabel($bottomLabel)
  {
    $this->bottomLabel = $bottomLabel;
  }
  
  public function getBottomLabel()
  {
    return $this->bottomLabel;
  }
  
  public function setBottomLabelText(GoogleAppsCardV1TextParagraph $bottomLabelText)
  {
    $this->bottomLabelText = $bottomLabelText;
  }
  
  public function getBottomLabelText()
  {
    return $this->bottomLabelText;
  }
  
  public function setButton(GoogleAppsCardV1Button $button)
  {
    $this->button = $button;
  }
  
  public function getButton()
  {
    return $this->button;
  }
  
  public function setContentText(GoogleAppsCardV1TextParagraph $contentText)
  {
    $this->contentText = $contentText;
  }
  
  public function getContentText()
  {
    return $this->contentText;
  }
  
  public function setEndIcon(GoogleAppsCardV1Icon $endIcon)
  {
    $this->endIcon = $endIcon;
  }
  
  public function getEndIcon()
  {
    return $this->endIcon;
  }
  
  public function setIcon(GoogleAppsCardV1Icon $icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setOnClick(GoogleAppsCardV1OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setStartIcon(GoogleAppsCardV1Icon $startIcon)
  {
    $this->startIcon = $startIcon;
  }
  
  public function getStartIcon()
  {
    return $this->startIcon;
  }
  
  public function setStartIconVerticalAlignment($startIconVerticalAlignment)
  {
    $this->startIconVerticalAlignment = $startIconVerticalAlignment;
  }
  
  public function getStartIconVerticalAlignment()
  {
    return $this->startIconVerticalAlignment;
  }
  
  public function setSwitchControl(GoogleAppsCardV1SwitchControl $switchControl)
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
  
  public function setTopLabelText(GoogleAppsCardV1TextParagraph $topLabelText)
  {
    $this->topLabelText = $topLabelText;
  }
  
  public function getTopLabelText()
  {
    return $this->topLabelText;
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


class_alias(GoogleAppsCardV1DecoratedText::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1DecoratedText');
