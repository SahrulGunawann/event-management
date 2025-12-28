<?php


namespace Google\Service\OracleDatabase;

class DataCollectionOptions extends \Google\Model
{
  
  public $diagnosticsEventsEnabled;
  
  public $healthMonitoringEnabled;
  
  public $incidentLogsEnabled;

  
  public function setDiagnosticsEventsEnabled($diagnosticsEventsEnabled)
  {
    $this->diagnosticsEventsEnabled = $diagnosticsEventsEnabled;
  }
  
  public function getDiagnosticsEventsEnabled()
  {
    return $this->diagnosticsEventsEnabled;
  }
  
  public function setHealthMonitoringEnabled($healthMonitoringEnabled)
  {
    $this->healthMonitoringEnabled = $healthMonitoringEnabled;
  }
  
  public function getHealthMonitoringEnabled()
  {
    return $this->healthMonitoringEnabled;
  }
  
  public function setIncidentLogsEnabled($incidentLogsEnabled)
  {
    $this->incidentLogsEnabled = $incidentLogsEnabled;
  }
  
  public function getIncidentLogsEnabled()
  {
    return $this->incidentLogsEnabled;
  }
}


class_alias(DataCollectionOptions::class, 'Google_Service_OracleDatabase_DataCollectionOptions');
