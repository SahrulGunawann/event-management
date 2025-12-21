<?php


namespace Google\Service\AdSenseHost;

class AdStyle extends \Google\Model
{
  protected $colorsType = AdStyleColors::class;
  protected $colorsDataType = '';
  
  public $corners;
  protected $fontType = AdStyleFont::class;
  protected $fontDataType = '';
  
  public $kind;

  
  public function setColors(AdStyleColors $colors)
  {
    $this->colors = $colors;
  }
  
  public function getColors()
  {
    return $this->colors;
  }
  
  public function setCorners($corners)
  {
    $this->corners = $corners;
  }
  
  public function getCorners()
  {
    return $this->corners;
  }
  
  public function setFont(AdStyleFont $font)
  {
    $this->font = $font;
  }
  
  public function getFont()
  {
    return $this->font;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(AdStyle::class, 'Google_Service_AdSenseHost_AdStyle');
