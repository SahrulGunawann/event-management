<?php


namespace Google\Service\Compute;

class NodeGroupMaintenanceWindow extends \Google\Model
{
  protected $maintenanceDurationType = Duration::class;
  protected $maintenanceDurationDataType = '';
  
  public $startTime;

  
  public function setMaintenanceDuration(Duration $maintenanceDuration)
  {
    $this->maintenanceDuration = $maintenanceDuration;
  }
  
  public function getMaintenanceDuration()
  {
    return $this->maintenanceDuration;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(NodeGroupMaintenanceWindow::class, 'Google_Service_Compute_NodeGroupMaintenanceWindow');
