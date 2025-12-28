<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaRunAccessReportRequest extends \Google\Collection
{
  protected $collection_key = 'orderBys';
  protected $dateRangesType = GoogleAnalyticsAdminV1betaAccessDateRange::class;
  protected $dateRangesDataType = 'array';
  protected $dimensionFilterType = GoogleAnalyticsAdminV1betaAccessFilterExpression::class;
  protected $dimensionFilterDataType = '';
  protected $dimensionsType = GoogleAnalyticsAdminV1betaAccessDimension::class;
  protected $dimensionsDataType = 'array';
  
  public $expandGroups;
  
  public $includeAllUsers;
  
  public $limit;
  protected $metricFilterType = GoogleAnalyticsAdminV1betaAccessFilterExpression::class;
  protected $metricFilterDataType = '';
  protected $metricsType = GoogleAnalyticsAdminV1betaAccessMetric::class;
  protected $metricsDataType = 'array';
  
  public $offset;
  protected $orderBysType = GoogleAnalyticsAdminV1betaAccessOrderBy::class;
  protected $orderBysDataType = 'array';
  
  public $returnEntityQuota;
  
  public $timeZone;

  
  public function setDateRanges($dateRanges)
  {
    $this->dateRanges = $dateRanges;
  }
  
  public function getDateRanges()
  {
    return $this->dateRanges;
  }
  
  public function setDimensionFilter(GoogleAnalyticsAdminV1betaAccessFilterExpression $dimensionFilter)
  {
    $this->dimensionFilter = $dimensionFilter;
  }
  
  public function getDimensionFilter()
  {
    return $this->dimensionFilter;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setExpandGroups($expandGroups)
  {
    $this->expandGroups = $expandGroups;
  }
  
  public function getExpandGroups()
  {
    return $this->expandGroups;
  }
  
  public function setIncludeAllUsers($includeAllUsers)
  {
    $this->includeAllUsers = $includeAllUsers;
  }
  
  public function getIncludeAllUsers()
  {
    return $this->includeAllUsers;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setMetricFilter(GoogleAnalyticsAdminV1betaAccessFilterExpression $metricFilter)
  {
    $this->metricFilter = $metricFilter;
  }
  
  public function getMetricFilter()
  {
    return $this->metricFilter;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrderBys($orderBys)
  {
    $this->orderBys = $orderBys;
  }
  
  public function getOrderBys()
  {
    return $this->orderBys;
  }
  
  public function setReturnEntityQuota($returnEntityQuota)
  {
    $this->returnEntityQuota = $returnEntityQuota;
  }
  
  public function getReturnEntityQuota()
  {
    return $this->returnEntityQuota;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(GoogleAnalyticsAdminV1betaRunAccessReportRequest::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaRunAccessReportRequest');
