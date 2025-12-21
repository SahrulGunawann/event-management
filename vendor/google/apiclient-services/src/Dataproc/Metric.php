<?php


namespace Google\Service\Dataproc;

class Metric extends \Google\Collection
{
  
  public const METRIC_SOURCE_METRIC_SOURCE_UNSPECIFIED = 'METRIC_SOURCE_UNSPECIFIED';
  
  public const METRIC_SOURCE_MONITORING_AGENT_DEFAULTS = 'MONITORING_AGENT_DEFAULTS';
  
  public const METRIC_SOURCE_HDFS = 'HDFS';
  
  public const METRIC_SOURCE_SPARK = 'SPARK';
  
  public const METRIC_SOURCE_YARN = 'YARN';
  
  public const METRIC_SOURCE_SPARK_HISTORY_SERVER = 'SPARK_HISTORY_SERVER';
  
  public const METRIC_SOURCE_HIVESERVER2 = 'HIVESERVER2';
  
  public const METRIC_SOURCE_HIVEMETASTORE = 'HIVEMETASTORE';
  
  public const METRIC_SOURCE_FLINK = 'FLINK';
  protected $collection_key = 'metricOverrides';
  
  public $metricOverrides;
  
  public $metricSource;

  
  public function setMetricOverrides($metricOverrides)
  {
    $this->metricOverrides = $metricOverrides;
  }
  
  public function getMetricOverrides()
  {
    return $this->metricOverrides;
  }
  
  public function setMetricSource($metricSource)
  {
    $this->metricSource = $metricSource;
  }
  
  public function getMetricSource()
  {
    return $this->metricSource;
  }
}


class_alias(Metric::class, 'Google_Service_Dataproc_Metric');
