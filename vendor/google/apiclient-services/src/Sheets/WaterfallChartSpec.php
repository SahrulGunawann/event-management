<?php


namespace Google\Service\Sheets;

class WaterfallChartSpec extends \Google\Collection
{
  
  public const STACKED_TYPE_WATERFALL_STACKED_TYPE_UNSPECIFIED = 'WATERFALL_STACKED_TYPE_UNSPECIFIED';
  
  public const STACKED_TYPE_STACKED = 'STACKED';
  
  public const STACKED_TYPE_SEQUENTIAL = 'SEQUENTIAL';
  protected $collection_key = 'series';
  protected $connectorLineStyleType = LineStyle::class;
  protected $connectorLineStyleDataType = '';
  protected $domainType = WaterfallChartDomain::class;
  protected $domainDataType = '';
  
  public $firstValueIsTotal;
  
  public $hideConnectorLines;
  protected $seriesType = WaterfallChartSeries::class;
  protected $seriesDataType = 'array';
  
  public $stackedType;
  protected $totalDataLabelType = DataLabel::class;
  protected $totalDataLabelDataType = '';

  
  public function setConnectorLineStyle(LineStyle $connectorLineStyle)
  {
    $this->connectorLineStyle = $connectorLineStyle;
  }
  
  public function getConnectorLineStyle()
  {
    return $this->connectorLineStyle;
  }
  
  public function setDomain(WaterfallChartDomain $domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setFirstValueIsTotal($firstValueIsTotal)
  {
    $this->firstValueIsTotal = $firstValueIsTotal;
  }
  
  public function getFirstValueIsTotal()
  {
    return $this->firstValueIsTotal;
  }
  
  public function setHideConnectorLines($hideConnectorLines)
  {
    $this->hideConnectorLines = $hideConnectorLines;
  }
  
  public function getHideConnectorLines()
  {
    return $this->hideConnectorLines;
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
  
  public function setTotalDataLabel(DataLabel $totalDataLabel)
  {
    $this->totalDataLabel = $totalDataLabel;
  }
  
  public function getTotalDataLabel()
  {
    return $this->totalDataLabel;
  }
}


class_alias(WaterfallChartSpec::class, 'Google_Service_Sheets_WaterfallChartSpec');
