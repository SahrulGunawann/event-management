<?php


namespace Google\Service\CloudSearch;

class Formatting extends \Google\Model
{
  
  public $bold;
  
  public $highlight;
  
  public $italics;
  
  public $strikethrough;
  
  public $style;
  
  public $underline;

  
  public function setBold($bold)
  {
    $this->bold = $bold;
  }
  
  public function getBold()
  {
    return $this->bold;
  }
  
  public function setHighlight($highlight)
  {
    $this->highlight = $highlight;
  }
  
  public function getHighlight()
  {
    return $this->highlight;
  }
  
  public function setItalics($italics)
  {
    $this->italics = $italics;
  }
  
  public function getItalics()
  {
    return $this->italics;
  }
  
  public function setStrikethrough($strikethrough)
  {
    $this->strikethrough = $strikethrough;
  }
  
  public function getStrikethrough()
  {
    return $this->strikethrough;
  }
  
  public function setStyle($style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
  
  public function setUnderline($underline)
  {
    $this->underline = $underline;
  }
  
  public function getUnderline()
  {
    return $this->underline;
  }
}


class_alias(Formatting::class, 'Google_Service_CloudSearch_Formatting');
