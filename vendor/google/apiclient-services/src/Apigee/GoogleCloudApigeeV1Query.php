<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Query extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $csvDelimiter;
  
  public $dimensions;
  
  public $envgroupHostname;
  
  public $filter;
  
  public $groupByTimeUnit;
  
  public $limit;
  protected $metricsType = GoogleCloudApigeeV1QueryMetric::class;
  protected $metricsDataType = 'array';
  
  public $name;
  
  public $outputFormat;
  
  public $reportDefinitionId;
  
  public $timeRange;

  
  public function setCsvDelimiter($csvDelimiter)
  {
    $this->csvDelimiter = $csvDelimiter;
  }
  
  public function getCsvDelimiter()
  {
    return $this->csvDelimiter;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setEnvgroupHostname($envgroupHostname)
  {
    $this->envgroupHostname = $envgroupHostname;
  }
  
  public function getEnvgroupHostname()
  {
    return $this->envgroupHostname;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setGroupByTimeUnit($groupByTimeUnit)
  {
    $this->groupByTimeUnit = $groupByTimeUnit;
  }
  
  public function getGroupByTimeUnit()
  {
    return $this->groupByTimeUnit;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputFormat($outputFormat)
  {
    $this->outputFormat = $outputFormat;
  }
  
  public function getOutputFormat()
  {
    return $this->outputFormat;
  }
  
  public function setReportDefinitionId($reportDefinitionId)
  {
    $this->reportDefinitionId = $reportDefinitionId;
  }
  
  public function getReportDefinitionId()
  {
    return $this->reportDefinitionId;
  }
  
  public function setTimeRange($timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
}


class_alias(GoogleCloudApigeeV1Query::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Query');
