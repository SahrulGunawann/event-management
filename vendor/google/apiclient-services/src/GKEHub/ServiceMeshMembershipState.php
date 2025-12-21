<?php


namespace Google\Service\GKEHub;

class ServiceMeshMembershipState extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = ServiceMeshCondition::class;
  protected $conditionsDataType = 'array';
  protected $controlPlaneManagementType = ServiceMeshControlPlaneManagement::class;
  protected $controlPlaneManagementDataType = '';
  protected $dataPlaneManagementType = ServiceMeshDataPlaneManagement::class;
  protected $dataPlaneManagementDataType = '';

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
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


class_alias(ServiceMeshMembershipState::class, 'Google_Service_GKEHub_ServiceMeshMembershipState');
