<?php


namespace Google\Service\Sheets;

class HistogramChartSpec extends \Google\Collection
{
  
  public const LEGEND_POSITION_HISTOGRAM_CHART_LEGEND_POSITION_UNSPECIFIED = 'HISTOGRAM_CHART_LEGEND_POSITION_UNSPECIFIED';
  
  public const LEGEND_POSITION_BOTTOM_LEGEND = 'BOTTOM_LEGEND';
  
  public const LEGEND_POSITION_LEFT_LEGEND = 'LEFT_LEGEND';
  
  public const LEGEND_POSITION_RIGHT_LEGEND = 'RIGHT_LEGEND';
  
  public const LEGEND_POSITION_TOP_LEGEND = 'TOP_LEGEND';
  
  public const LEGEND_POSITION_NO_LEGEND = 'NO_LEGEND';
  
  public const LEGEND_POSITION_INSIDE_LEGEND = 'INSIDE_LEGEND';
  protected $collection_key = 'series';
  
  public $bucketSize;
  
  public $legendPosition;
  
  public $outlierPercentile;
  protected $seriesType = HistogramSeries::class;
  protected $seriesDataType = 'array';
  
  public $showItemDividers;

  public function setBucketSize($bucketSize)
  {
    $this->bucketSize = $bucketSize;
  }
  public function getBucketSize()
  {
    return $this->bucketSize;
  }
  
  public function setLegendPosition($legendPosition)
  {
    $this->legendPosition = $legendPosition;
  }
  
  public function getLegendPosition()
  {
    return $this->legendPosition;
  }
  public function setOutlierPercentile($outlierPercentile)
  {
    $this->outlierPercentile = $outlierPercentile;
  }
  public function getOutlierPercentile()
  {
    return $this->outlierPercentile;
  }
  
  public function setSeries($series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
  
  public function setShowItemDividers($showItemDividers)
  {
    $this->showItemDividers = $showItemDividers;
  }
  
  public function getShowItemDividers()
  {
    return $this->showItemDividers;
  }
}


class_alias(HistogramChartSpec::class, 'Google_Service_Sheets_HistogramChartSpec');
