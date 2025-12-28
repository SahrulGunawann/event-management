<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineLoggingConnectorRunErrorContext extends \Google\Model
{
  
  public $connectorRun;
  
  public $dataConnector;
  
  public $endTime;
  
  public $entity;
  
  public $operation;
  
  public $startTime;
  
  public $syncType;

  
  public function setConnectorRun($connectorRun)
  {
    $this->connectorRun = $connectorRun;
  }
  
  public function getConnectorRun()
  {
    return $this->connectorRun;
  }
  
  public function setDataConnector($dataConnector)
  {
    $this->dataConnector = $dataConnector;
  }
  
  public function getDataConnector()
  {
    return $this->dataConnector;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setSyncType($syncType)
  {
    $this->syncType = $syncType;
  }
  
  public function getSyncType()
  {
    return $this->syncType;
  }
}


class_alias(GoogleCloudDiscoveryengineLoggingConnectorRunErrorContext::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineLoggingConnectorRunErrorContext');
