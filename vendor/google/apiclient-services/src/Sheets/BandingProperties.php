<?php


namespace Google\Service\Sheets;

class BandingProperties extends \Google\Model
{
  protected $firstBandColorType = Color::class;
  protected $firstBandColorDataType = '';
  protected $firstBandColorStyleType = ColorStyle::class;
  protected $firstBandColorStyleDataType = '';
  protected $footerColorType = Color::class;
  protected $footerColorDataType = '';
  protected $footerColorStyleType = ColorStyle::class;
  protected $footerColorStyleDataType = '';
  protected $headerColorType = Color::class;
  protected $headerColorDataType = '';
  protected $headerColorStyleType = ColorStyle::class;
  protected $headerColorStyleDataType = '';
  protected $secondBandColorType = Color::class;
  protected $secondBandColorDataType = '';
  protected $secondBandColorStyleType = ColorStyle::class;
  protected $secondBandColorStyleDataType = '';

  
  public function setFirstBandColor(Color $firstBandColor)
  {
    $this->firstBandColor = $firstBandColor;
  }
  
  public function getFirstBandColor()
  {
    return $this->firstBandColor;
  }
  
  public function setFirstBandColorStyle(ColorStyle $firstBandColorStyle)
  {
    $this->firstBandColorStyle = $firstBandColorStyle;
  }
  
  public function getFirstBandColorStyle()
  {
    return $this->firstBandColorStyle;
  }
  
  public function setFooterColor(Color $footerColor)
  {
    $this->footerColor = $footerColor;
  }
  
  public function getFooterColor()
  {
    return $this->footerColor;
  }
  
  public function setFooterColorStyle(ColorStyle $footerColorStyle)
  {
    $this->footerColorStyle = $footerColorStyle;
  }
  
  public function getFooterColorStyle()
  {
    return $this->footerColorStyle;
  }
  
  public function setHeaderColor(Color $headerColor)
  {
    $this->headerColor = $headerColor;
  }
  
  public function getHeaderColor()
  {
    return $this->headerColor;
  }
  
  public function setHeaderColorStyle(ColorStyle $headerColorStyle)
  {
    $this->headerColorStyle = $headerColorStyle;
  }
  
  public function getHeaderColorStyle()
  {
    return $this->headerColorStyle;
  }
  
  public function setSecondBandColor(Color $secondBandColor)
  {
    $this->secondBandColor = $secondBandColor;
  }
  
  public function getSecondBandColor()
  {
    return $this->secondBandColor;
  }
  
  public function setSecondBandColorStyle(ColorStyle $secondBandColorStyle)
  {
    $this->secondBandColorStyle = $secondBandColorStyle;
  }
  
  public function getSecondBandColorStyle()
  {
    return $this->secondBandColorStyle;
  }
}


class_alias(BandingProperties::class, 'Google_Service_Sheets_BandingProperties');
