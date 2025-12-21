<?php


namespace Google\Service\Sheets;

class PieChartSpec extends \Google\Model
{
  
  public const LEGEND_POSITION_PIE_CHART_LEGEND_POSITION_UNSPECIFIED = 'PIE_CHART_LEGEND_POSITION_UNSPECIFIED';
  
  public const LEGEND_POSITION_BOTTOM_LEGEND = 'BOTTOM_LEGEND';
  
  public const LEGEND_POSITION_LEFT_LEGEND = 'LEFT_LEGEND';
  
  public const LEGEND_POSITION_RIGHT_LEGEND = 'RIGHT_LEGEND';
  
  public const LEGEND_POSITION_TOP_LEGEND = 'TOP_LEGEND';
  
  public const LEGEND_POSITION_NO_LEGEND = 'NO_LEGEND';
  
  public const LEGEND_POSITION_LABELED_LEGEND = 'LABELED_LEGEND';
  protected $domainType = ChartData::class;
  protected $domainDataType = '';
  
  public $legendPosition;
  
  public $pieHole;
  protected $seriesType = ChartData::class;
  protected $seriesDataType = '';
  
  public $threeDimensional;

  
  public function setDomain(ChartData $domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setLegendPosition($legendPosition)
  {
    $this->legendPosition = $legendPosition;
  }
  
  public function getLegendPosition()
  {
    return $this->legendPosition;
  }
  public function setPieHole($pieHole)
  {
    $this->pieHole = $pieHole;
  }
  public function getPieHole()
  {
    return $this->pieHole;
  }
  
  public function setSeries(ChartData $series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
  
  public function setThreeDimensional($threeDimensional)
  {
    $this->threeDimensional = $threeDimensional;
  }
  
  public function getThreeDimensional()
  {
    return $this->threeDimensional;
  }
}


class_alias(PieChartSpec::class, 'Google_Service_Sheets_PieChartSpec');
