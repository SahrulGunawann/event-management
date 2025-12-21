<?php


namespace Google\Service\GKEHub;

class AnthosVMSubFeatureState extends \Google\Model
{
  
  public $description;
  
  public $installationState;
  protected $migrateStateType = MigrateState::class;
  protected $migrateStateDataType = '';
  protected $serviceMeshStateType = ServiceMeshState::class;
  protected $serviceMeshStateDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setInstallationState($installationState)
  {
    $this->installationState = $installationState;
  }
  
  public function getInstallationState()
  {
    return $this->installationState;
  }
  
  public function setMigrateState(MigrateState $migrateState)
  {
    $this->migrateState = $migrateState;
  }
  
  public function getMigrateState()
  {
    return $this->migrateState;
  }
  
  public function setServiceMeshState(ServiceMeshState $serviceMeshState)
  {
    $this->serviceMeshState = $serviceMeshState;
  }
  
  public function getServiceMeshState()
  {
    return $this->serviceMeshState;
  }
}


class_alias(AnthosVMSubFeatureState::class, 'Google_Service_GKEHub_AnthosVMSubFeatureState');
