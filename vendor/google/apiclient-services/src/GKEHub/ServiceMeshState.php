<?php


namespace Google\Service\GKEHub;

class ServiceMeshState extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $analysisMessagesType = ServiceMeshAnalysisMessage::class;
  protected $analysisMessagesDataType = 'array';
  protected $conditionsType = ServiceMeshCondition::class;
  protected $conditionsDataType = 'array';
  
  public $configApiVersion;
  protected $controlPlaneManagementType = ServiceMeshControlPlaneManagement::class;
  protected $controlPlaneManagementDataType = '';
  protected $dataPlaneManagementType = ServiceMeshDataPlaneManagement::class;
  protected $dataPlaneManagementDataType = '';

  
  public function setAnalysisMessages($analysisMessages)
  {
    $this->analysisMessages = $analysisMessages;
  }
  
  public function getAnalysisMessages()
  {
    return $this->analysisMessages;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setConfigApiVersion($configApiVersion)
  {
    $this->configApiVersion = $configApiVersion;
  }
  
  public function getConfigApiVersion()
  {
    return $this->configApiVersion;
  }
  
  public function setControlPlaneManagement(ServiceMeshControlPlaneManagement $controlPlaneManagement)
  {
    $this->controlPlaneManagement = $controlPlaneManagement;
  }
  
  public function getControlPlaneManagement()
  {
    return $this->controlPlaneManagement;
  }
  
  public function setDataPlaneManagement(ServiceMeshDataPlaneManagement $dataPlaneManagement)
  {
    $this->dataPlaneManagement = $dataPlaneManagement;
  }
  
  public function getDataPlaneManagement()
  {
    return $this->dataPlaneManagement;
  }
}


class_alias(ServiceMeshState::class, 'Google_Service_GKEHub_ServiceMeshState');
