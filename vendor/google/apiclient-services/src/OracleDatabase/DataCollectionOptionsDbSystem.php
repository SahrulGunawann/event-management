<?php


namespace Google\Service\OracleDatabase;

class DataCollectionOptionsDbSystem extends \Google\Model
{
  
  public $isDiagnosticsEventsEnabled;
  
  public $isIncidentLogsEnabled;

  
  public function setIsDiagnosticsEventsEnabled($isDiagnosticsEventsEnabled)
  {
    $this->isDiagnosticsEventsEnabled = $isDiagnosticsEventsEnabled;
  }
  
  public function getIsDiagnosticsEventsEnabled()
  {
    return $this->isDiagnosticsEventsEnabled;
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


class_alias(DataCollectionOptionsDbSystem::class, 'Google_Service_OracleDatabase_DataCollectionOptionsDbSystem');
