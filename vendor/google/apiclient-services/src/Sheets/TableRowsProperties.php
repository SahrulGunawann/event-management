<?php


namespace Google\Service\Sheets;

class TableRowsProperties extends \Google\Model
{
  protected $firstBandColorStyleType = ColorStyle::class;
  protected $firstBandColorStyleDataType = '';
  protected $footerColorStyleType = ColorStyle::class;
  protected $footerColorStyleDataType = '';
  protected $headerColorStyleType = ColorStyle::class;
  protected $headerColorStyleDataType = '';
  protected $secondBandColorStyleType = ColorStyle::class;
  protected $secondBandColorStyleDataType = '';

  
  public function setFirstBandColorStyle(ColorStyle $firstBandColorStyle)
  {
    $this->firstBandColorStyle = $firstBandColorStyle;
  }
  
  public function getFirstBandColorStyle()
  {
    return $this->firstBandColorStyle;
  }
  
  public function setFooterColorStyle(ColorStyle $footerColorStyle)
  {
    $this->footerColorStyle = $footerColorStyle;
  }
  
  public function getFooterColorStyle()
  {
    return $this->footerColorStyle;
  }
  
  public function setHeaderColorStyle(ColorStyle $headerColorStyle)
  {
    $this->headerColorStyle = $headerColorStyle;
  }
  
  public function getHeaderColorStyle()
  {
    return $this->headerColorStyle;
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


class_alias(TableRowsProperties::class, 'Google_Service_Sheets_TableRowsProperties');
