<?php


namespace Google\Service\Sheets;

class HistogramSeries extends \Google\Model
{
  protected $barColorType = Color::class;
  protected $barColorDataType = '';
  protected $barColorStyleType = ColorStyle::class;
  protected $barColorStyleDataType = '';
  protected $dataType = ChartData::class;
  protected $dataDataType = '';

  
  public function setBarColor(Color $barColor)
  {
    $this->barColor = $barColor;
  }
  
  public function getBarColor()
  {
    return $this->barColor;
  }
  
  public function setBarColorStyle(ColorStyle $barColorStyle)
  {
    $this->barColorStyle = $barColorStyle;
  }
  
  public function getBarColorStyle()
  {
    return $this->barColorStyle;
  }
  
  public function setData(ChartData $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
}


class_alias(HistogramSeries::class, 'Google_Service_Sheets_HistogramSeries');
