<?php


namespace Google\Service\CloudSearch;

class BackgroundColoredText extends \Google\Model
{
  public const BACKGROUND_COLOR_UNKNOWN_COLOR = 'UNKNOWN_COLOR';
  public const BACKGROUND_COLOR_WHITE = 'WHITE';
  public const BACKGROUND_COLOR_YELLOW = 'YELLOW';
  public const BACKGROUND_COLOR_ORANGE = 'ORANGE';
  public const BACKGROUND_COLOR_GREEN = 'GREEN';
  public const BACKGROUND_COLOR_BLUE = 'BLUE';
  public const BACKGROUND_COLOR_GREY = 'GREY';
  
  public $backgroundColor;
  
  public $text;

  
  public function setBackgroundColor($backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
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


class_alias(BackgroundColoredText::class, 'Google_Service_CloudSearch_BackgroundColoredText');
