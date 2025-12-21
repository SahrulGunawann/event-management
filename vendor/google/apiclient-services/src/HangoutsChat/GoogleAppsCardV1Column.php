<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Column extends \Google\Collection
{
  
  public const HORIZONTAL_ALIGNMENT_HORIZONTAL_ALIGNMENT_UNSPECIFIED = 'HORIZONTAL_ALIGNMENT_UNSPECIFIED';
  
  public const HORIZONTAL_ALIGNMENT_START = 'START';
  
  public const HORIZONTAL_ALIGNMENT_CENTER = 'CENTER';
  
  public const HORIZONTAL_ALIGNMENT_END = 'END';
  
  public const HORIZONTAL_SIZE_STYLE_HORIZONTAL_SIZE_STYLE_UNSPECIFIED = 'HORIZONTAL_SIZE_STYLE_UNSPECIFIED';
  
  public const HORIZONTAL_SIZE_STYLE_FILL_AVAILABLE_SPACE = 'FILL_AVAILABLE_SPACE';
  
  public const HORIZONTAL_SIZE_STYLE_FILL_MINIMUM_SPACE = 'FILL_MINIMUM_SPACE';
  
  public const VERTICAL_ALIGNMENT_VERTICAL_ALIGNMENT_UNSPECIFIED = 'VERTICAL_ALIGNMENT_UNSPECIFIED';
  
  public const VERTICAL_ALIGNMENT_CENTER = 'CENTER';
  
  public const VERTICAL_ALIGNMENT_TOP = 'TOP';
  
  public const VERTICAL_ALIGNMENT_BOTTOM = 'BOTTOM';
  protected $collection_key = 'widgets';
  
  public $horizontalAlignment;
  
  public $horizontalSizeStyle;
  
  public $verticalAlignment;
  protected $widgetsType = GoogleAppsCardV1Widgets::class;
  protected $widgetsDataType = 'array';

  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
  
  public function setHorizontalSizeStyle($horizontalSizeStyle)
  {
    $this->horizontalSizeStyle = $horizontalSizeStyle;
  }
  
  public function getHorizontalSizeStyle()
  {
    return $this->horizontalSizeStyle;
  }
  
  public function setVerticalAlignment($verticalAlignment)
  {
    $this->verticalAlignment = $verticalAlignment;
  }
  
  public function getVerticalAlignment()
  {
    return $this->verticalAlignment;
  }
  
  public function setWidgets($widgets)
  {
    $this->widgets = $widgets;
  }
  
  public function getWidgets()
  {
    return $this->widgets;
  }
}


class_alias(GoogleAppsCardV1Column::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Column');
