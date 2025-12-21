<?php


namespace Google\Service\Sheets;

class BasicChartSeries extends \Google\Collection
{
  
  public const TARGET_AXIS_BASIC_CHART_AXIS_POSITION_UNSPECIFIED = 'BASIC_CHART_AXIS_POSITION_UNSPECIFIED';
  
  public const TARGET_AXIS_BOTTOM_AXIS = 'BOTTOM_AXIS';
  
  public const TARGET_AXIS_LEFT_AXIS = 'LEFT_AXIS';
  
  public const TARGET_AXIS_RIGHT_AXIS = 'RIGHT_AXIS';
  
  public const TYPE_BASIC_CHART_TYPE_UNSPECIFIED = 'BASIC_CHART_TYPE_UNSPECIFIED';
  
  public const TYPE_BAR = 'BAR';
  
  public const TYPE_LINE = 'LINE';
  
  public const TYPE_AREA = 'AREA';
  
  public const TYPE_COLUMN = 'COLUMN';
  
  public const TYPE_SCATTER = 'SCATTER';
  
  public const TYPE_COMBO = 'COMBO';
  
  public const TYPE_STEPPED_AREA = 'STEPPED_AREA';
  protected $collection_key = 'styleOverrides';
  protected $colorType = Color::class;
  protected $colorDataType = '';
  protected $colorStyleType = ColorStyle::class;
  protected $colorStyleDataType = '';
  protected $dataLabelType = DataLabel::class;
  protected $dataLabelDataType = '';
  protected $lineStyleType = LineStyle::class;
  protected $lineStyleDataType = '';
  protected $pointStyleType = PointStyle::class;
  protected $pointStyleDataType = '';
  protected $seriesType = ChartData::class;
  protected $seriesDataType = '';
  protected $styleOverridesType = BasicSeriesDataPointStyleOverride::class;
  protected $styleOverridesDataType = 'array';
  
  public $targetAxis;
  
  public $type;

  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setColorStyle(ColorStyle $colorStyle)
  {
    $this->colorStyle = $colorStyle;
  }
  
  public function getColorStyle()
  {
    return $this->colorStyle;
  }
  
  public function setDataLabel(DataLabel $dataLabel)
  {
    $this->dataLabel = $dataLabel;
  }
  
  public function getDataLabel()
  {
    return $this->dataLabel;
  }
  
  public function setLineStyle(LineStyle $lineStyle)
  {
    $this->lineStyle = $lineStyle;
  }
  
  public function getLineStyle()
  {
    return $this->lineStyle;
  }
  
  public function setPointStyle(PointStyle $pointStyle)
  {
    $this->pointStyle = $pointStyle;
  }
  
  public function getPointStyle()
  {
    return $this->pointStyle;
  }
  
  public function setSeries(ChartData $series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
  
  public function setStyleOverrides($styleOverrides)
  {
    $this->styleOverrides = $styleOverrides;
  }
  
  public function getStyleOverrides()
  {
    return $this->styleOverrides;
  }
  
  public function setTargetAxis($targetAxis)
  {
    $this->targetAxis = $targetAxis;
  }
  
  public function getTargetAxis()
  {
    return $this->targetAxis;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(BasicChartSeries::class, 'Google_Service_Sheets_BasicChartSeries');
