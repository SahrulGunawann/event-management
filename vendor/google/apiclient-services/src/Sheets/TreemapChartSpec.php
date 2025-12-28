<?php


namespace Google\Service\Sheets;

class TreemapChartSpec extends \Google\Model
{
  protected $colorDataType = ChartData::class;
  protected $colorDataDataType = '';
  protected $colorScaleType = TreemapChartColorScale::class;
  protected $colorScaleDataType = '';
  protected $headerColorType = Color::class;
  protected $headerColorDataType = '';
  protected $headerColorStyleType = ColorStyle::class;
  protected $headerColorStyleDataType = '';
  
  public $hideTooltips;
  
  public $hintedLevels;
  protected $labelsType = ChartData::class;
  protected $labelsDataType = '';
  
  public $levels;
  
  public $maxValue;
  
  public $minValue;
  protected $parentLabelsType = ChartData::class;
  protected $parentLabelsDataType = '';
  protected $sizeDataType = ChartData::class;
  protected $sizeDataDataType = '';
  protected $textFormatType = TextFormat::class;
  protected $textFormatDataType = '';

  
  public function setColorData(ChartData $colorData)
  {
    $this->colorData = $colorData;
  }
  
  public function getColorData()
  {
    return $this->colorData;
  }
  
  public function setColorScale(TreemapChartColorScale $colorScale)
  {
    $this->colorScale = $colorScale;
  }
  
  public function getColorScale()
  {
    return $this->colorScale;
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
  
  public function setHideTooltips($hideTooltips)
  {
    $this->hideTooltips = $hideTooltips;
  }
  
  public function getHideTooltips()
  {
    return $this->hideTooltips;
  }
  
  public function setHintedLevels($hintedLevels)
  {
    $this->hintedLevels = $hintedLevels;
  }
  
  public function getHintedLevels()
  {
    return $this->hintedLevels;
  }
  
  public function setLabels(ChartData $labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLevels($levels)
  {
    $this->levels = $levels;
  }
  
  public function getLevels()
  {
    return $this->levels;
  }
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setParentLabels(ChartData $parentLabels)
  {
    $this->parentLabels = $parentLabels;
  }
  
  public function getParentLabels()
  {
    return $this->parentLabels;
  }
  
  public function setSizeData(ChartData $sizeData)
  {
    $this->sizeData = $sizeData;
  }
  
  public function getSizeData()
  {
    return $this->sizeData;
  }
  
  public function setTextFormat(TextFormat $textFormat)
  {
    $this->textFormat = $textFormat;
  }
  
  public function getTextFormat()
  {
    return $this->textFormat;
  }
}


class_alias(TreemapChartSpec::class, 'Google_Service_Sheets_TreemapChartSpec');
