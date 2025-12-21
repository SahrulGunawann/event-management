<?php


namespace Google\Service\Dfareporting;

class PathReportCompatibleFields extends \Google\Collection
{
  protected $collection_key = 'pathFilters';
  protected $channelGroupingsType = Dimension::class;
  protected $channelGroupingsDataType = 'array';
  protected $dimensionsType = Dimension::class;
  protected $dimensionsDataType = 'array';
  
  public $kind;
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  protected $pathFiltersType = Dimension::class;
  protected $pathFiltersDataType = 'array';

  
  public function setChannelGroupings($channelGroupings)
  {
    $this->channelGroupings = $channelGroupings;
  }
  
  public function getChannelGroupings()
  {
    return $this->channelGroupings;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setPathFilters($pathFilters)
  {
    $this->pathFilters = $pathFilters;
  }
  
  public function getPathFilters()
  {
    return $this->pathFilters;
  }
}


class_alias(PathReportCompatibleFields::class, 'Google_Service_Dfareporting_PathReportCompatibleFields');
