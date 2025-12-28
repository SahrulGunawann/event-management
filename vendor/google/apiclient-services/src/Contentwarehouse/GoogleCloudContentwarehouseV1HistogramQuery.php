<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1HistogramQuery extends \Google\Model
{
  protected $filtersType = GoogleCloudContentwarehouseV1HistogramQueryPropertyNameFilter::class;
  protected $filtersDataType = '';
  
  public $histogramQuery;
  
  public $requirePreciseResultSize;

  
  public function setFilters(GoogleCloudContentwarehouseV1HistogramQueryPropertyNameFilter $filters)
  {
    $this->filters = $filters;
  }
  
  public function getFilters()
  {
    return $this->filters;
  }
  
  public function setHistogramQuery($histogramQuery)
  {
    $this->histogramQuery = $histogramQuery;
  }
  
  public function getHistogramQuery()
  {
    return $this->histogramQuery;
  }
  
  public function setRequirePreciseResultSize($requirePreciseResultSize)
  {
    $this->requirePreciseResultSize = $requirePreciseResultSize;
  }
  
  public function getRequirePreciseResultSize()
  {
    return $this->requirePreciseResultSize;
  }
}


class_alias(GoogleCloudContentwarehouseV1HistogramQuery::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1HistogramQuery');
