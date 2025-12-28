<?php


namespace Google\Service\SearchConsole;

class SearchAnalyticsQueryRequest extends \Google\Collection
{
  public const AGGREGATION_TYPE_AUTO = 'AUTO';
  public const AGGREGATION_TYPE_BY_PROPERTY = 'BY_PROPERTY';
  public const AGGREGATION_TYPE_BY_PAGE = 'BY_PAGE';
  public const AGGREGATION_TYPE_BY_NEWS_SHOWCASE_PANEL = 'BY_NEWS_SHOWCASE_PANEL';
  
  public const DATA_STATE_DATA_STATE_UNSPECIFIED = 'DATA_STATE_UNSPECIFIED';
  
  public const DATA_STATE_FINAL = 'FINAL';
  
  public const DATA_STATE_ALL = 'ALL';
  
  public const DATA_STATE_HOURLY_ALL = 'HOURLY_ALL';
  public const SEARCH_TYPE_WEB = 'WEB';
  public const SEARCH_TYPE_IMAGE = 'IMAGE';
  public const SEARCH_TYPE_VIDEO = 'VIDEO';
  
  public const SEARCH_TYPE_NEWS = 'NEWS';
  
  public const SEARCH_TYPE_DISCOVER = 'DISCOVER';
  
  public const SEARCH_TYPE_GOOGLE_NEWS = 'GOOGLE_NEWS';
  public const TYPE_WEB = 'WEB';
  public const TYPE_IMAGE = 'IMAGE';
  public const TYPE_VIDEO = 'VIDEO';
  
  public const TYPE_NEWS = 'NEWS';
  
  public const TYPE_DISCOVER = 'DISCOVER';
  
  public const TYPE_GOOGLE_NEWS = 'GOOGLE_NEWS';
  protected $collection_key = 'dimensions';
  
  public $aggregationType;
  
  public $dataState;
  protected $dimensionFilterGroupsType = ApiDimensionFilterGroup::class;
  protected $dimensionFilterGroupsDataType = 'array';
  
  public $dimensions;
  
  public $endDate;
  
  public $rowLimit;
  
  public $searchType;
  
  public $startDate;
  
  public $startRow;
  
  public $type;

  
  public function setAggregationType($aggregationType)
  {
    $this->aggregationType = $aggregationType;
  }
  
  public function getAggregationType()
  {
    return $this->aggregationType;
  }
  
  public function setDataState($dataState)
  {
    $this->dataState = $dataState;
  }
  
  public function getDataState()
  {
    return $this->dataState;
  }
  
  public function setDimensionFilterGroups($dimensionFilterGroups)
  {
    $this->dimensionFilterGroups = $dimensionFilterGroups;
  }
  
  public function getDimensionFilterGroups()
  {
    return $this->dimensionFilterGroups;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setRowLimit($rowLimit)
  {
    $this->rowLimit = $rowLimit;
  }
  
  public function getRowLimit()
  {
    return $this->rowLimit;
  }
  
  public function setSearchType($searchType)
  {
    $this->searchType = $searchType;
  }
  
  public function getSearchType()
  {
    return $this->searchType;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setStartRow($startRow)
  {
    $this->startRow = $startRow;
  }
  
  public function getStartRow()
  {
    return $this->startRow;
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


class_alias(SearchAnalyticsQueryRequest::class, 'Google_Service_SearchConsole_SearchAnalyticsQueryRequest');
