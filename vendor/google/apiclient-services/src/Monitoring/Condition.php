<?php


namespace Google\Service\Monitoring;

class Condition extends \Google\Model
{
  protected $conditionAbsentType = MetricAbsence::class;
  protected $conditionAbsentDataType = '';
  protected $conditionMatchedLogType = LogMatch::class;
  protected $conditionMatchedLogDataType = '';
  protected $conditionMonitoringQueryLanguageType = MonitoringQueryLanguageCondition::class;
  protected $conditionMonitoringQueryLanguageDataType = '';
  protected $conditionPrometheusQueryLanguageType = PrometheusQueryLanguageCondition::class;
  protected $conditionPrometheusQueryLanguageDataType = '';
  protected $conditionSqlType = SqlCondition::class;
  protected $conditionSqlDataType = '';
  protected $conditionThresholdType = MetricThreshold::class;
  protected $conditionThresholdDataType = '';
  
  public $displayName;
  
  public $name;

  
  public function setConditionAbsent(MetricAbsence $conditionAbsent)
  {
    $this->conditionAbsent = $conditionAbsent;
  }
  
  public function getConditionAbsent()
  {
    return $this->conditionAbsent;
  }
  
  public function setConditionMatchedLog(LogMatch $conditionMatchedLog)
  {
    $this->conditionMatchedLog = $conditionMatchedLog;
  }
  
  public function getConditionMatchedLog()
  {
    return $this->conditionMatchedLog;
  }
  
  public function setConditionMonitoringQueryLanguage(MonitoringQueryLanguageCondition $conditionMonitoringQueryLanguage)
  {
    $this->conditionMonitoringQueryLanguage = $conditionMonitoringQueryLanguage;
  }
  
  public function getConditionMonitoringQueryLanguage()
  {
    return $this->conditionMonitoringQueryLanguage;
  }
  
  public function setConditionPrometheusQueryLanguage(PrometheusQueryLanguageCondition $conditionPrometheusQueryLanguage)
  {
    $this->conditionPrometheusQueryLanguage = $conditionPrometheusQueryLanguage;
  }
  
  public function getConditionPrometheusQueryLanguage()
  {
    return $this->conditionPrometheusQueryLanguage;
  }
  
  public function setConditionSql(SqlCondition $conditionSql)
  {
    $this->conditionSql = $conditionSql;
  }
  
  public function getConditionSql()
  {
    return $this->conditionSql;
  }
  
  public function setConditionThreshold(MetricThreshold $conditionThreshold)
  {
    $this->conditionThreshold = $conditionThreshold;
  }
  
  public function getConditionThreshold()
  {
    return $this->conditionThreshold;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Condition::class, 'Google_Service_Monitoring_Condition');
