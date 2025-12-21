<?php


namespace Google\Service\Sheets;

class TreemapChartColorScale extends \Google\Model
{
  protected $maxValueColorType = Color::class;
  protected $maxValueColorDataType = '';
  protected $maxValueColorStyleType = ColorStyle::class;
  protected $maxValueColorStyleDataType = '';
  protected $midValueColorType = Color::class;
  protected $midValueColorDataType = '';
  protected $midValueColorStyleType = ColorStyle::class;
  protected $midValueColorStyleDataType = '';
  protected $minValueColorType = Color::class;
  protected $minValueColorDataType = '';
  protected $minValueColorStyleType = ColorStyle::class;
  protected $minValueColorStyleDataType = '';
  protected $noDataColorType = Color::class;
  protected $noDataColorDataType = '';
  protected $noDataColorStyleType = ColorStyle::class;
  protected $noDataColorStyleDataType = '';

  
  public function setMaxValueColor(Color $maxValueColor)
  {
    $this->maxValueColor = $maxValueColor;
  }
  
  public function getMaxValueColor()
  {
    return $this->maxValueColor;
  }
  
  public function setMaxValueColorStyle(ColorStyle $maxValueColorStyle)
  {
    $this->maxValueColorStyle = $maxValueColorStyle;
  }
  
  public function getMaxValueColorStyle()
  {
    return $this->maxValueColorStyle;
  }
  
  public function setMidValueColor(Color $midValueColor)
  {
    $this->midValueColor = $midValueColor;
  }
  
  public function getMidValueColor()
  {
    return $this->midValueColor;
  }
  
  public function setMidValueColorStyle(ColorStyle $midValueColorStyle)
  {
    $this->midValueColorStyle = $midValueColorStyle;
  }
  
  public function getMidValueColorStyle()
  {
    return $this->midValueColorStyle;
  }
  
  public function setMinValueColor(Color $minValueColor)
  {
    $this->minValueColor = $minValueColor;
  }
  
  public function getMinValueColor()
  {
    return $this->minValueColor;
  }
  
  public function setMinValueColorStyle(ColorStyle $minValueColorStyle)
  {
    $this->minValueColorStyle = $minValueColorStyle;
  }
  
  public function getMinValueColorStyle()
  {
    return $this->minValueColorStyle;
  }
  
  public function setNoDataColor(Color $noDataColor)
  {
    $this->noDataColor = $noDataColor;
  }
  
  public function getNoDataColor()
  {
    return $this->noDataColor;
  }
  
  public function setNoDataColorStyle(ColorStyle $noDataColorStyle)
  {
    $this->noDataColorStyle = $noDataColorStyle;
  }
  
  public function getNoDataColorStyle()
  {
    return $this->noDataColorStyle;
  }
}


class_alias(TreemapChartColorScale::class, 'Google_Service_Sheets_TreemapChartColorScale');
