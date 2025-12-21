<?php


namespace Google\Service\GKEHub;

class ConfigManagementPolicyControllerState extends \Google\Model
{
  protected $deploymentStateType = ConfigManagementGatekeeperDeploymentState::class;
  protected $deploymentStateDataType = '';
  protected $migrationType = ConfigManagementPolicyControllerMigration::class;
  protected $migrationDataType = '';
  protected $versionType = ConfigManagementPolicyControllerVersion::class;
  protected $versionDataType = '';

  
  public function setDeploymentState(ConfigManagementGatekeeperDeploymentState $deploymentState)
  {
    $this->deploymentState = $deploymentState;
  }
  
  public function getDeploymentState()
  {
    return $this->deploymentState;
  }
  
  public function setMigration(ConfigManagementPolicyControllerMigration $migration)
  {
    $this->migration = $migration;
  }
  
  public function getMigration()
  {
    return $this->migration;
  }
  
  public function setVersion(ConfigManagementPolicyControllerVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ConfigManagementPolicyControllerState::class, 'Google_Service_GKEHub_ConfigManagementPolicyControllerState');
