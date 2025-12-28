<?php


namespace Google\Service\Compute;

class ReservationBlockPhysicalTopologyInstance extends \Google\Model
{
  
  public $instanceId;
  protected $physicalHostTopologyType = ReservationBlockPhysicalTopologyInstancePhysicalHostTopology::class;
  protected $physicalHostTopologyDataType = '';
  
  public $projectId;

  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setPhysicalHostTopology(ReservationBlockPhysicalTopologyInstancePhysicalHostTopology $physicalHostTopology)
  {
    $this->physicalHostTopology = $physicalHostTopology;
  }
  
  public function getPhysicalHostTopology()
  {
    return $this->physicalHostTopology;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(ReservationBlockPhysicalTopologyInstance::class, 'Google_Service_Compute_ReservationBlockPhysicalTopologyInstance');
