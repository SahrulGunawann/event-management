<?php


namespace Google\Service\GKEHub;

class AnthosVMSubFeatureSpec extends \Google\Model
{
  
  public $enabled;
  protected $migrateSpecType = MigrateSpec::class;
  protected $migrateSpecDataType = '';
  protected $serviceMeshSpecType = ServiceMeshSpec::class;
  protected $serviceMeshSpecDataType = '';

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMigrateSpec(MigrateSpec $migrateSpec)
  {
    $this->migrateSpec = $migrateSpec;
  }
  
  public function getMigrateSpec()
  {
    return $this->migrateSpec;
  }
  
  public function setServiceMeshSpec(ServiceMeshSpec $serviceMeshSpec)
  {
    $this->serviceMeshSpec = $serviceMeshSpec;
  }
  
  public function getServiceMeshSpec()
  {
    return $this->serviceMeshSpec;
  }
}


class_alias(AnthosVMSubFeatureSpec::class, 'Google_Service_GKEHub_AnthosVMSubFeatureSpec');
