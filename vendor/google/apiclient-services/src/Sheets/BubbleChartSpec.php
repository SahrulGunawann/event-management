<?php


namespace Google\Service\Sheets;

class BubbleChartSpec extends \Google\Model
{
  
  public const LEGEND_POSITION_BUBBLE_CHART_LEGEND_POSITION_UNSPECIFIED = 'BUBBLE_CHART_LEGEND_POSITION_UNSPECIFIED';
  
  public const LEGEND_POSITION_BOTTOM_LEGEND = 'BOTTOM_LEGEND';
  
  public const LEGEND_POSITION_LEFT_LEGEND = 'LEFT_LEGEND';
  
  public const LEGEND_POSITION_RIGHT_LEGEND = 'RIGHT_LEGEND';
  
  public const LEGEND_POSITION_TOP_LEGEND = 'TOP_LEGEND';
  
  public const LEGEND_POSITION_NO_LEGEND = 'NO_LEGEND';
  
  public const LEGEND_POSITION_INSIDE_LEGEND = 'INSIDE_LEGEND';
  protected $bubbleBorderColorType = Color::class;
  protected $bubbleBorderColorDataType = '';
  protected $bubbleBorderColorStyleType = ColorStyle::class;
  protected $bubbleBorderColorStyleDataType = '';
  protected $bubbleLabelsType = ChartData::class;
  protected $bubbleLabelsDataType = '';
  
  public $bubbleMaxRadiusSize;
  
  public $bubbleMinRadiusSize;
  
  public $bubbleOpacity;
  protected $bubbleSizesType = ChartData::class;
  protected $bubbleSizesDataType = '';
  protected $bubbleTextStyleType = TextFormat::class;
  protected $bubbleTextStyleDataType = '';
  protected $domainType = ChartData::class;
  protected $domainDataType = '';
  protected $groupIdsType = ChartData::class;
  protected $groupIdsDataType = '';
  
  public $legendPosition;
  protected $seriesType = ChartData::class;
  protected $seriesDataType = '';

  
  public function setBubbleBorderColor(Color $bubbleBorderColor)
  {
    $this->bubbleBorderColor = $bubbleBorderColor;
  }
  
  public function getBubbleBorderColor()
  {
    return $this->bubbleBorderColor;
  }
  
  public function setBubbleBorderColorStyle(ColorStyle $bubbleBorderColorStyle)
  {
    $this->bubbleBorderColorStyle = $bubbleBorderColorStyle;
  }
  
  public function getBubbleBorderColorStyle()
  {
    return $this->bubbleBorderColorStyle;
  }
  
  public function setBubbleLabels(ChartData $bubbleLabels)
  {
    $this->bubbleLabels = $bubbleLabels;
  }
  
  public function getBubbleLabels()
  {
    return $this->bubbleLabels;
  }
  
  public function setBubbleMaxRadiusSize($bubbleMaxRadiusSize)
  {
    $this->bubbleMaxRadiusSize = $bubbleMaxRadiusSize;
  }
  
  public function getBubbleMaxRadiusSize()
  {
    return $this->bubbleMaxRadiusSize;
  }
  
  public function setBubbleMinRadiusSize($bubbleMinRadiusSize)
  {
    $this->bubbleMinRadiusSize = $bubbleMinRadiusSize;
  }
  
  public function getBubbleMinRadiusSize()
  {
    return $this->bubbleMinRadiusSize;
  }
  
  public function setBubbleOpacity($bubbleOpacity)
  {
    $this->bubbleOpacity = $bubbleOpacity;
  }
  
  public function getBubbleOpacity()
  {
    return $this->bubbleOpacity;
  }
  
  public function setBubbleSizes(ChartData $bubbleSizes)
  {
    $this->bubbleSizes = $bubbleSizes;
  }
  
  public function getBubbleSizes()
  {
    return $this->bubbleSizes;
  }
  
  public function setBubbleTextStyle(TextFormat $bubbleTextStyle)
  {
    $this->bubbleTextStyle = $bubbleTextStyle;
  }
  
  public function getBubbleTextStyle()
  {
    return $this->bubbleTextStyle;
  }
  
  public function setDomain(ChartData $domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setGroupIds(ChartData $groupIds)
  {
    $this->groupIds = $groupIds;
  }
  
  public function getGroupIds()
  {
    return $this->groupIds;
  }
  
  public function setLegendPosition($legendPosition)
  {
    $this->legendPosition = $legendPosition;
  }
  
  public function getLegendPosition()
  {
    return $this->legendPosition;
  }
  
  public function setSeries(ChartData $series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
}


class_alias(BubbleChartSpec::class, 'Google_Service_Sheets_BubbleChartSpec');
