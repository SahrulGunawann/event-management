<?php


namespace Google\Service\OracleDatabase;

class DataCollectionOptionsCommon extends \Google\Model
{
  
  public $isDiagnosticsEventsEnabled;
  
  public $isHealthMonitoringEnabled;
  
  public $isIncidentLogsEnabled;

  
  public function setIsDiagnosticsEventsEnabled($isDiagnosticsEventsEnabled)
  {
    $this->isDiagnosticsEventsEnabled = $isDiagnosticsEventsEnabled;
  }
  
  public function getIsDiagnosticsEventsEnabled()
  {
    return $this->isDiagnosticsEventsEnabled;
  }
  
  public function setIsHealthMonitoringEnabled($isHealthMonitoringEnabled)
  {
    $this->isHealthMonitoringEnabled = $isHealthMonitoringEnabled;
  }
  
  public function getIsHealthMonitoringEnabled()
  {
    return $this->isHealthMonitoringEnabled;
  }
  
  public function setIsIncidentLogsEnabled($isIncidentLogsEnabled)
  {
    $this->isIncidentLogsEnabled = $isIncidentLogsEnabled;
  }
  
  public function getIsIncidentLogsEnabled()
  {
    return $this->isIncidentLogsEnabled;
  }
}


class_alias(DataCollectionOptionsCommon::class, 'Google_Service_OracleDatabase_DataCollectionOptionsCommon');
