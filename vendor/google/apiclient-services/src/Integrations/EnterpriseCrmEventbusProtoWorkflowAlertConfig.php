<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoWorkflowAlertConfig extends \Google\Model
{
  
  public const METRIC_TYPE_METRIC_TYPE_UNSPECIFIED = 'METRIC_TYPE_UNSPECIFIED';
  
  public const METRIC_TYPE_EVENT_ERROR_RATE = 'EVENT_ERROR_RATE';
  
  public const METRIC_TYPE_EVENT_WARNING_RATE = 'EVENT_WARNING_RATE';
  
  public const METRIC_TYPE_TASK_ERROR_RATE = 'TASK_ERROR_RATE';
  
  public const METRIC_TYPE_TASK_WARNING_RATE = 'TASK_WARNING_RATE';
  
  public const METRIC_TYPE_TASK_RATE = 'TASK_RATE';
  
  public const METRIC_TYPE_EVENT_RATE = 'EVENT_RATE';
  
  public const METRIC_TYPE_EVENT_AVERAGE_DURATION = 'EVENT_AVERAGE_DURATION';
  
  public const METRIC_TYPE_EVENT_PERCENTILE_DURATION = 'EVENT_PERCENTILE_DURATION';
  
  public const METRIC_TYPE_TASK_AVERAGE_DURATION = 'TASK_AVERAGE_DURATION';
  
  public const METRIC_TYPE_TASK_PERCENTILE_DURATION = 'TASK_PERCENTILE_DURATION';
  public const THRESHOLD_TYPE_UNSPECIFIED_THRESHOLD_TYPE = 'UNSPECIFIED_THRESHOLD_TYPE';
  
  public const THRESHOLD_TYPE_EXPECTED_MIN = 'EXPECTED_MIN';
  public const THRESHOLD_TYPE_EXPECTED_MAX = 'EXPECTED_MAX';
  
  public $aggregationPeriod;
  
  public $alertDisabled;
  
  public $alertName;
  
  public $clientId;
  
  public $durationThresholdMs;
  protected $errorEnumListType = EnterpriseCrmEventbusProtoBaseAlertConfigErrorEnumList::class;
  protected $errorEnumListDataType = '';
  
  public $metricType;
  
  public $numAggregationPeriods;
  
  public $onlyFinalAttempt;
  
  public $playbookUrl;
  
  public $thresholdType;
  protected $thresholdValueType = EnterpriseCrmEventbusProtoBaseAlertConfigThresholdValue::class;
  protected $thresholdValueDataType = '';
  protected $warningEnumListType = EnterpriseCrmEventbusProtoBaseAlertConfigErrorEnumList::class;
  protected $warningEnumListDataType = '';

  
  public function setAggregationPeriod($aggregationPeriod)
  {
    $this->aggregationPeriod = $aggregationPeriod;
  }
  
  public function getAggregationPeriod()
  {
    return $this->aggregationPeriod;
  }
  
  public function setAlertDisabled($alertDisabled)
  {
    $this->alertDisabled = $alertDisabled;
  }
  
  public function getAlertDisabled()
  {
    return $this->alertDisabled;
  }
  
  public function setAlertName($alertName)
  {
    $this->alertName = $alertName;
  }
  
  public function getAlertName()
  {
    return $this->alertName;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setDurationThresholdMs($durationThresholdMs)
  {
    $this->durationThresholdMs = $durationThresholdMs;
  }
  
  public function getDurationThresholdMs()
  {
    return $this->durationThresholdMs;
  }
  
  public function setErrorEnumList(EnterpriseCrmEventbusProtoBaseAlertConfigErrorEnumList $errorEnumList)
  {
    $this->errorEnumList = $errorEnumList;
  }
  
  public function getErrorEnumList()
  {
    return $this->errorEnumList;
  }
  
  public function setMetricType($metricType)
  {
    $this->metricType = $metricType;
  }
  
  public function getMetricType()
  {
    return $this->metricType;
  }
  
  public function setNumAggregationPeriods($numAggregationPeriods)
  {
    $this->numAggregationPeriods = $numAggregationPeriods;
  }
  
  public function getNumAggregationPeriods()
  {
    return $this->numAggregationPeriods;
  }
  
  public function setOnlyFinalAttempt($onlyFinalAttempt)
  {
    $this->onlyFinalAttempt = $onlyFinalAttempt;
  }
  
  public function getOnlyFinalAttempt()
  {
    return $this->onlyFinalAttempt;
  }
  
  public function setPlaybookUrl($playbookUrl)
  {
    $this->playbookUrl = $playbookUrl;
  }
  
  public function getPlaybookUrl()
  {
    return $this->playbookUrl;
  }
  
  public function setThresholdType($thresholdType)
  {
    $this->thresholdType = $thresholdType;
  }
  
  public function getThresholdType()
  {
    return $this->thresholdType;
  }
  
  public function setThresholdValue(EnterpriseCrmEventbusProtoBaseAlertConfigThresholdValue $thresholdValue)
  {
    $this->thresholdValue = $thresholdValue;
  }
  
  public function getThresholdValue()
  {
    return $this->thresholdValue;
  }
  
  public function setWarningEnumList(EnterpriseCrmEventbusProtoBaseAlertConfigErrorEnumList $warningEnumList)
  {
    $this->warningEnumList = $warningEnumList;
  }
  
  public function getWarningEnumList()
  {
    return $this->warningEnumList;
  }
}


class_alias(EnterpriseCrmEventbusProtoWorkflowAlertConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoWorkflowAlertConfig');
