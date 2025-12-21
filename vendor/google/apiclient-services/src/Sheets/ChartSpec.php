<?php


namespace Google\Service\Sheets;

class ChartSpec extends \Google\Collection
{
  
  public const HIDDEN_DIMENSION_STRATEGY_CHART_HIDDEN_DIMENSION_STRATEGY_UNSPECIFIED = 'CHART_HIDDEN_DIMENSION_STRATEGY_UNSPECIFIED';
  
  public const HIDDEN_DIMENSION_STRATEGY_SKIP_HIDDEN_ROWS_AND_COLUMNS = 'SKIP_HIDDEN_ROWS_AND_COLUMNS';
  
  public const HIDDEN_DIMENSION_STRATEGY_SKIP_HIDDEN_ROWS = 'SKIP_HIDDEN_ROWS';
  
  public const HIDDEN_DIMENSION_STRATEGY_SKIP_HIDDEN_COLUMNS = 'SKIP_HIDDEN_COLUMNS';
  
  public const HIDDEN_DIMENSION_STRATEGY_SHOW_ALL = 'SHOW_ALL';
  protected $collection_key = 'sortSpecs';
  
  public $altText;
  protected $backgroundColorType = Color::class;
  protected $backgroundColorDataType = '';
  protected $backgroundColorStyleType = ColorStyle::class;
  protected $backgroundColorStyleDataType = '';
  protected $basicChartType = BasicChartSpec::class;
  protected $basicChartDataType = '';
  protected $bubbleChartType = BubbleChartSpec::class;
  protected $bubbleChartDataType = '';
  protected $candlestickChartType = CandlestickChartSpec::class;
  protected $candlestickChartDataType = '';
  protected $dataSourceChartPropertiesType = DataSourceChartProperties::class;
  protected $dataSourceChartPropertiesDataType = '';
  protected $filterSpecsType = FilterSpec::class;
  protected $filterSpecsDataType = 'array';
  
  public $fontName;
  
  public $hiddenDimensionStrategy;
  protected $histogramChartType = HistogramChartSpec::class;
  protected $histogramChartDataType = '';
  
  public $maximized;
  protected $orgChartType = OrgChartSpec::class;
  protected $orgChartDataType = '';
  protected $pieChartType = PieChartSpec::class;
  protected $pieChartDataType = '';
  protected $scorecardChartType = ScorecardChartSpec::class;
  protected $scorecardChartDataType = '';
  protected $sortSpecsType = SortSpec::class;
  protected $sortSpecsDataType = 'array';
  
  public $subtitle;
  protected $subtitleTextFormatType = TextFormat::class;
  protected $subtitleTextFormatDataType = '';
  protected $subtitleTextPositionType = TextPosition::class;
  protected $subtitleTextPositionDataType = '';
  
  public $title;
  protected $titleTextFormatType = TextFormat::class;
  protected $titleTextFormatDataType = '';
  protected $titleTextPositionType = TextPosition::class;
  protected $titleTextPositionDataType = '';
  protected $treemapChartType = TreemapChartSpec::class;
  protected $treemapChartDataType = '';
  protected $waterfallChartType = WaterfallChartSpec::class;
  protected $waterfallChartDataType = '';

  
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  
  public function getAltText()
  {
    return $this->altText;
  }
  
  public function setBackgroundColor(Color $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setBackgroundColorStyle(ColorStyle $backgroundColorStyle)
  {
    $this->backgroundColorStyle = $backgroundColorStyle;
  }
  
  public function getBackgroundColorStyle()
  {
    return $this->backgroundColorStyle;
  }
  
  public function setBasicChart(BasicChartSpec $basicChart)
  {
    $this->basicChart = $basicChart;
  }
  
  public function getBasicChart()
  {
    return $this->basicChart;
  }
  
  public function setBubbleChart(BubbleChartSpec $bubbleChart)
  {
    $this->bubbleChart = $bubbleChart;
  }
  
  public function getBubbleChart()
  {
    return $this->bubbleChart;
  }
  
  public function setCandlestickChart(CandlestickChartSpec $candlestickChart)
  {
    $this->candlestickChart = $candlestickChart;
  }
  
  public function getCandlestickChart()
  {
    return $this->candlestickChart;
  }
  
  public function setDataSourceChartProperties(DataSourceChartProperties $dataSourceChartProperties)
  {
    $this->dataSourceChartProperties = $dataSourceChartProperties;
  }
  
  public function getDataSourceChartProperties()
  {
    return $this->dataSourceChartProperties;
  }
  
  public function setFilterSpecs($filterSpecs)
  {
    $this->filterSpecs = $filterSpecs;
  }
  
  public function getFilterSpecs()
  {
    return $this->filterSpecs;
  }
  
  public function setFontName($fontName)
  {
    $this->fontName = $fontName;
  }
  
  public function getFontName()
  {
    return $this->fontName;
  }
  
  public function setHiddenDimensionStrategy($hiddenDimensionStrategy)
  {
    $this->hiddenDimensionStrategy = $hiddenDimensionStrategy;
  }
  
  public function getHiddenDimensionStrategy()
  {
    return $this->hiddenDimensionStrategy;
  }
  
  public function setHistogramChart(HistogramChartSpec $histogramChart)
  {
    $this->histogramChart = $histogramChart;
  }
  
  public function getHistogramChart()
  {
    return $this->histogramChart;
  }
  
  public function setMaximized($maximized)
  {
    $this->maximized = $maximized;
  }
  
  public function getMaximized()
  {
    return $this->maximized;
  }
  
  public function setOrgChart(OrgChartSpec $orgChart)
  {
    $this->orgChart = $orgChart;
  }
  
  public function getOrgChart()
  {
    return $this->orgChart;
  }
  
  public function setPieChart(PieChartSpec $pieChart)
  {
    $this->pieChart = $pieChart;
  }
  
  public function getPieChart()
  {
    return $this->pieChart;
  }
  
  public function setScorecardChart(ScorecardChartSpec $scorecardChart)
  {
    $this->scorecardChart = $scorecardChart;
  }
  
  public function getScorecardChart()
  {
    return $this->scorecardChart;
  }
  
  public function setSortSpecs($sortSpecs)
  {
    $this->sortSpecs = $sortSpecs;
  }
  
  public function getSortSpecs()
  {
    return $this->sortSpecs;
  }
  
  public function setSubtitle($subtitle)
  {
    $this->subtitle = $subtitle;
  }
  
  public function getSubtitle()
  {
    return $this->subtitle;
  }
  
  public function setSubtitleTextFormat(TextFormat $subtitleTextFormat)
  {
    $this->subtitleTextFormat = $subtitleTextFormat;
  }
  
  public function getSubtitleTextFormat()
  {
    return $this->subtitleTextFormat;
  }
  
  public function setSubtitleTextPosition(TextPosition $subtitleTextPosition)
  {
    $this->subtitleTextPosition = $subtitleTextPosition;
  }
  
  public function getSubtitleTextPosition()
  {
    return $this->subtitleTextPosition;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTitleTextFormat(TextFormat $titleTextFormat)
  {
    $this->titleTextFormat = $titleTextFormat;
  }
  
  public function getTitleTextFormat()
  {
    return $this->titleTextFormat;
  }
  
  public function setTitleTextPosition(TextPosition $titleTextPosition)
  {
    $this->titleTextPosition = $titleTextPosition;
  }
  
  public function getTitleTextPosition()
  {
    return $this->titleTextPosition;
  }
  
  public function setTreemapChart(TreemapChartSpec $treemapChart)
  {
    $this->treemapChart = $treemapChart;
  }
  
  public function getTreemapChart()
  {
    return $this->treemapChart;
  }
  
  public function setWaterfallChart(WaterfallChartSpec $waterfallChart)
  {
    $this->waterfallChart = $waterfallChart;
  }
  
  public function getWaterfallChart()
  {
    return $this->waterfallChart;
  }
}


class_alias(ChartSpec::class, 'Google_Service_Sheets_ChartSpec');
