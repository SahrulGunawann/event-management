<?php


namespace Google\Service\Container;

class MaintenancePolicy extends \Google\Model
{
  
  public $resourceVersion;
  protected $windowType = MaintenanceWindow::class;
  protected $windowDataType = '';

  
  public function setResourceVersion($resourceVersion)
  {
    $this->resourceVersion = $resourceVersion;
  }
  
  public function getResourceVersion()
  {
    return $this->resourceVersion;
  }
  
  public function setWindow(MaintenanceWindow $window)
  {
    $this->window = $window;
  }
  
  public function getWindow()
  {
    return $this->window;
  }
}


class_alias(MaintenancePolicy::class, 'Google_Service_Container_MaintenancePolicy');
