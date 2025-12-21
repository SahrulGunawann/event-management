<?php


namespace Google\Service\ShoppingContent;

class TextWithTooltip extends \Google\Model
{
  
  public const TOOLTIP_ICON_STYLE_TOOLTIP_ICON_STYLE_UNSPECIFIED = 'TOOLTIP_ICON_STYLE_UNSPECIFIED';
  
  public const TOOLTIP_ICON_STYLE_INFO = 'INFO';
  
  public const TOOLTIP_ICON_STYLE_QUESTION = 'QUESTION';
  
  public $simpleTooltipValue;
  
  public $simpleValue;
  
  public $tooltipIconStyle;

  
  public function setSimpleTooltipValue($simpleTooltipValue)
  {
    $this->simpleTooltipValue = $simpleTooltipValue;
  }
  
  public function getSimpleTooltipValue()
  {
    return $this->simpleTooltipValue;
  }
  
  public function setSimpleValue($simpleValue)
  {
    $this->simpleValue = $simpleValue;
  }
  
  public function getSimpleValue()
  {
    return $this->simpleValue;
  }
  
  public function setTooltipIconStyle($tooltipIconStyle)
  {
    $this->tooltipIconStyle = $tooltipIconStyle;
  }
  
  public function getTooltipIconStyle()
  {
    return $this->tooltipIconStyle;
  }
}


class_alias(TextWithTooltip::class, 'Google_Service_ShoppingContent_TextWithTooltip');
