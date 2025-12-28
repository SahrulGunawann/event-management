<?php


namespace Google\Service\Sheets;

class BasicChartSpec extends \Google\Collection
{
  
  public const CHART_TYPE_BASIC_CHART_TYPE_UNSPECIFIED = 'BASIC_CHART_TYPE_UNSPECIFIED';
  
  public const CHART_TYPE_BAR = 'BAR';
  
  public const CHART_TYPE_LINE = 'LINE';
  
  public const CHART_TYPE_AREA = 'AREA';
  
  public const CHART_TYPE_COLUMN = 'COLUMN';
  
  public const CHART_TYPE_SCATTER = 'SCATTER';
  
  public const CHART_TYPE_COMBO = 'COMBO';
  
  public const CHART_TYPE_STEPPED_AREA = 'STEPPED_AREA';
  
  public const COMPARE_MODE_BASIC_CHART_COMPARE_MODE_UNSPECIFIED = 'BASIC_CHART_COMPARE_MODE_UNSPECIFIED';
  
  public const COMPARE_MODE_DATUM = 'DATUM';
  
  public const COMPARE_MODE_CATEGORY = 'CATEGORY';
  
  public const LEGEND_POSITION_BASIC_CHART_LEGEND_POSITION_UNSPECIFIED = 'BASIC_CHART_LEGEND_POSITION_UNSPECIFIED';
  
  public const LEGEND_POSITION_BOTTOM_LEGEND = 'BOTTOM_LEGEND';
  
  public const LEGEND_POSITION_LEFT_LEGEND = 'LEFT_LEGEND';
  
  public const LEGEND_POSITION_RIGHT_LEGEND = 'RIGHT_LEGEND';
  
  public const LEGEND_POSITION_TOP_LEGEND = 'TOP_LEGEND';
  
  public const LEGEND_POSITION_NO_LEGEND = 'NO_LEGEND';
  
  public const STACKED_TYPE_BASIC_CHART_STACKED_TYPE_UNSPECIFIED = 'BASIC_CHART_STACKED_TYPE_UNSPECIFIED';
  
  public const STACKED_TYPE_NOT_STACKED = 'NOT_STACKED';
  
  public const STACKED_TYPE_STACKED = 'STACKED';
  
  public const STACKED_TYPE_PERCENT_STACKED = 'PERCENT_STACKED';
  protected $collection_key = 'series';
  protected $axisType = BasicChartAxis::class;
  protected $axisDataType = 'array';
  
  public $chartType;
  
  public $compareMode;
  protected $domainsType = BasicChartDomain::class;
  protected $domainsDataType = 'array';
  
  public $headerCount;
  
  public $interpolateNulls;
  
  public $legendPosition;
  
  public $lineSmoothing;
  protected $seriesType = BasicChartSeries::class;
  protected $seriesDataType = 'array';
  
  public $stackedType;
  
  public $threeDimensional;
  protected $totalDataLabelType = DataLabel::class;
  protected $totalDataLabelDataType = '';

  
  public function setAxis($axis)
  {
    $this->axis = $axis;
  }
  
  public function getAxis()
  {
    return $this->axis;
  }
  
  public function setChartType($chartType)
  {
    $this->chartType = $chartType;
  }
  
  public function getChartType()
  {
    return $this->chartType;
  }
  
  public function setCompareMode($compareMode)
  {
    $this->compareMode = $compareMode;
  }
  
  public function getCompareMode()
  {
    return $this->compareMode;
  }
  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  
  public function setHeaderCount($headerCount)
  {
    $this->headerCount = $headerCount;
  }
  
  public function getHeaderCount()
  {
    return $this->headerCount;
  }
  
  public function setInterpolateNulls($interpolateNulls)
  {
    $this->interpolateNulls = $interpolateNulls;
  }
  
  public function getInterpolateNulls()
  {
    return $this->interpolateNulls;
  }
  
  public function setLegendPosition($legendPosition)
  {
    $this->legendPosition = $legendPosition;
  }
  
  public function getLegendPosition()
  {
    return $this->legendPosition;
  }
  
  public function setLineSmoothing($lineSmoothing)
  {
    $this->lineSmoothing = $lineSmoothing;
  }
  
  public function getLineSmoothing()
  {
    return $this->lineSmoothing;
  }
  
  public function setSeries($series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
  
  public function setStackedType($stackedType)
  {
    $this->stackedType = $stackedType;
  }
  
  public function getStackedType()
  {
    return $this->stackedType;
  }
  
  public function setThreeDimensional($threeDimensional)
  {
    $this->threeDimensional = $threeDimensional;
  }
  
  public function getThreeDimensional()
  {
    return $this->threeDimensional;
  }
  
  public function setTotalDataLabel(DataLabel $totalDataLabel)
  {
    $this->totalDataLabel = $totalDataLabel;
  }
  
  public function getTotalDataLabel()
  {
    return $this->totalDataLabel;
  }
}


class_alias(BasicChartSpec::class, 'Google_Service_Sheets_BasicChartSpec');
