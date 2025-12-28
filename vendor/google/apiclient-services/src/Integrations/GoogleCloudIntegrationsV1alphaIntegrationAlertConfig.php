<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationAlertConfig extends \Google\Model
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
  
  public const THRESHOLD_TYPE_THRESHOLD_TYPE_UNSPECIFIED = 'THRESHOLD_TYPE_UNSPECIFIED';
  
  public const THRESHOLD_TYPE_EXPECTED_MIN = 'EXPECTED_MIN';
  
  public const THRESHOLD_TYPE_EXPECTED_MAX = 'EXPECTED_MAX';
  
  public $aggregationPeriod;
  
  public $alertThreshold;
  
  public $disableAlert;
  
  public $displayName;
  
  public $durationThreshold;
  
  public $metricType;
  
  public $onlyFinalAttempt;
  
  public $thresholdType;
  protected $thresholdValueType = GoogleCloudIntegrationsV1alphaIntegrationAlertConfigThresholdValue::class;
  protected $thresholdValueDataType = '';

  
  public function setAggregationPeriod($aggregationPeriod)
  {
    $this->aggregationPeriod = $aggregationPeriod;
  }
  
  public function getAggregationPeriod()
  {
    return $this->aggregationPeriod;
  }
  
  public function setAlertThreshold($alertThreshold)
  {
    $this->alertThreshold = $alertThreshold;
  }
  
  public function getAlertThreshold()
  {
    return $this->alertThreshold;
  }
  
  public function setDisableAlert($disableAlert)
  {
    $this->disableAlert = $disableAlert;
  }
  
  public function getDisableAlert()
  {
    return $this->disableAlert;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDurationThreshold($durationThreshold)
  {
    $this->durationThreshold = $durationThreshold;
  }
  
  public function getDurationThreshold()
  {
    return $this->durationThreshold;
  }
  
  public function setMetricType($metricType)
  {
    $this->metricType = $metricType;
  }
  
  public function getMetricType()
  {
    return $this->metricType;
  }
  
  public function setOnlyFinalAttempt($onlyFinalAttempt)
  {
    $this->onlyFinalAttempt = $onlyFinalAttempt;
  }
  
  public function getOnlyFinalAttempt()
  {
    return $this->onlyFinalAttempt;
  }
  
  public function setThresholdType($thresholdType)
  {
    $this->thresholdType = $thresholdType;
  }
  
  public function getThresholdType()
  {
    return $this->thresholdType;
  }
  
  public function setThresholdValue(GoogleCloudIntegrationsV1alphaIntegrationAlertConfigThresholdValue $thresholdValue)
  {
    $this->thresholdValue = $thresholdValue;
  }
  
  public function getThresholdValue()
  {
    return $this->thresholdValue;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntegrationAlertConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationAlertConfig');
