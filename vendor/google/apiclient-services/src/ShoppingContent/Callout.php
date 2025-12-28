<?php


namespace Google\Service\ShoppingContent;

class Callout extends \Google\Model
{
  
  public const STYLE_HINT_CALLOUT_STYLE_HINT_UNSPECIFIED = 'CALLOUT_STYLE_HINT_UNSPECIFIED';
  
  public const STYLE_HINT_ERROR = 'ERROR';
  
  public const STYLE_HINT_WARNING = 'WARNING';
  
  public const STYLE_HINT_INFO = 'INFO';
  protected $fullMessageType = TextWithTooltip::class;
  protected $fullMessageDataType = '';
  
  public $styleHint;

  
  public function setFullMessage(TextWithTooltip $fullMessage)
  {
    $this->fullMessage = $fullMessage;
  }
  
  public function getFullMessage()
  {
    return $this->fullMessage;
  }
  
  public function setStyleHint($styleHint)
  {
    $this->styleHint = $styleHint;
  }
  
  public function getStyleHint()
  {
    return $this->styleHint;
  }
}


class_alias(Callout::class, 'Google_Service_ShoppingContent_Callout');
