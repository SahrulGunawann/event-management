<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1CollapseControl extends \Google\Model
{
  
  public const HORIZONTAL_ALIGNMENT_HORIZONTAL_ALIGNMENT_UNSPECIFIED = 'HORIZONTAL_ALIGNMENT_UNSPECIFIED';
  
  public const HORIZONTAL_ALIGNMENT_START = 'START';
  
  public const HORIZONTAL_ALIGNMENT_CENTER = 'CENTER';
  
  public const HORIZONTAL_ALIGNMENT_END = 'END';
  protected $collapseButtonType = GoogleAppsCardV1Button::class;
  protected $collapseButtonDataType = '';
  protected $expandButtonType = GoogleAppsCardV1Button::class;
  protected $expandButtonDataType = '';
  
  public $horizontalAlignment;

  
  public function setCollapseButton(GoogleAppsCardV1Button $collapseButton)
  {
    $this->collapseButton = $collapseButton;
  }
  
  public function getCollapseButton()
  {
    return $this->collapseButton;
  }
  
  public function setExpandButton(GoogleAppsCardV1Button $expandButton)
  {
    $this->expandButton = $expandButton;
  }
  
  public function getExpandButton()
  {
    return $this->expandButton;
  }
  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
}


class_alias(GoogleAppsCardV1CollapseControl::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1CollapseControl');
