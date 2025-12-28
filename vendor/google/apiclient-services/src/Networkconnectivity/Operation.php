<?php


namespace Google\Service\Networkconnectivity;

class Operation extends \Google\Collection
{
  protected $collection_key = 'traceSpans';
  public $consumerId;
  public $endTime;
  public $extensions;
  public $importance;
  public $labels;
  protected $logEntriesType = LogEntry::class;
  protected $logEntriesDataType = 'array';
  protected $metricValueSetsType = MetricValueSet::class;
  protected $metricValueSetsDataType = 'array';
  public $operationId;
  public $operationName;
  protected $quotaPropertiesType = QuotaProperties::class;
  protected $quotaPropertiesDataType = '';
  protected $resourcesType = ResourceInfo::class;
  protected $resourcesDataType = 'array';
  public $startTime;
  protected $traceSpansType = TraceSpan::class;
  protected $traceSpansDataType = 'array';
  public $userLabels;

  public function setConsumerId($consumerId)
  {
    $this->consumerId = $consumerId;
  }
  public function getConsumerId()
  {
    return $this->consumerId;
  }
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  public function getEndTime()
  {
    return $this->endTime;
  }
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  public function getExtensions()
  {
    return $this->extensions;
  }
  public function setImportance($importance)
  {
    $this->importance = $importance;
  }
  public function getImportance()
  {
    return $this->importance;
  }
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLogEntries($logEntries)
  {
    $this->logEntries = $logEntries;
  }
  
  public function getLogEntries()
  {
    return $this->logEntries;
  }
  
  public function setMetricValueSets($metricValueSets)
  {
    $this->metricValueSets = $metricValueSets;
  }
  
  public function getMetricValueSets()
  {
    return $this->metricValueSets;
  }
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  public function getOperationId()
  {
    return $this->operationId;
  }
  public function setOperationName($operationName)
  {
    $this->operationName = $operationName;
  }
  public function getOperationName()
  {
    return $this->operationName;
  }
  
  public function setQuotaProperties(QuotaProperties $quotaProperties)
  {
    $this->quotaProperties = $quotaProperties;
  }
  
  public function getQuotaProperties()
  {
    return $this->quotaProperties;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTraceSpans($traceSpans)
  {
    $this->traceSpans = $traceSpans;
  }
  
  public function getTraceSpans()
  {
    return $this->traceSpans;
  }
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(Operation::class, 'Google_Service_Networkconnectivity_Operation');
