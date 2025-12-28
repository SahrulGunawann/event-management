<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1ConnectorVersionInfraConfig extends \Google\Model
{
  
  public const DEPLOYMENT_MODEL_DEPLOYMENT_MODEL_UNSPECIFIED = 'DEPLOYMENT_MODEL_UNSPECIFIED';
  
  public const DEPLOYMENT_MODEL_GKE_MST = 'GKE_MST';
  
  public const DEPLOYMENT_MODEL_CLOUD_RUN_MST = 'CLOUD_RUN_MST';
  
  public const DEPLOYMENT_MODEL_MIGRATION_STATE_DEPLOYMENT_MODEL_MIGRATION_STATE_UNSPECIFIED = 'DEPLOYMENT_MODEL_MIGRATION_STATE_UNSPECIFIED';
  
  public const DEPLOYMENT_MODEL_MIGRATION_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const DEPLOYMENT_MODEL_MIGRATION_STATE_COMPLETED = 'COMPLETED';
  
  public const DEPLOYMENT_MODEL_MIGRATION_STATE_ROLLEDBACK = 'ROLLEDBACK';
  
  public const DEPLOYMENT_MODEL_MIGRATION_STATE_ROLLBACK_IN_PROGRESS = 'ROLLBACK_IN_PROGRESS';
  
  public const TLS_MIGRATION_STATE_TLS_MIGRATION_STATE_UNSPECIFIED = 'TLS_MIGRATION_STATE_UNSPECIFIED';
  
  public const TLS_MIGRATION_STATE_TLS_MIGRATION_NOT_STARTED = 'TLS_MIGRATION_NOT_STARTED';
  
  public const TLS_MIGRATION_STATE_TLS_MIGRATION_COMPLETED = 'TLS_MIGRATION_COMPLETED';
  
  public $connectionRatelimitWindowSeconds;
  
  public $deploymentModel;
  
  public $deploymentModelMigrationState;
  protected $hpaConfigType = GoogleCloudConnectorsV1HPAConfig::class;
  protected $hpaConfigDataType = '';
  
  public $internalclientRatelimitThreshold;
  
  public $maxInstanceRequestConcurrency;
  
  public $ratelimitThreshold;
  protected $resourceLimitsType = GoogleCloudConnectorsV1ResourceLimits::class;
  protected $resourceLimitsDataType = '';
  protected $resourceRequestsType = GoogleCloudConnectorsV1ResourceRequests::class;
  protected $resourceRequestsDataType = '';
  
  public $sharedDeployment;
  
  public $tlsMigrationState;

  
  public function setConnectionRatelimitWindowSeconds($connectionRatelimitWindowSeconds)
  {
    $this->connectionRatelimitWindowSeconds = $connectionRatelimitWindowSeconds;
  }
  
  public function getConnectionRatelimitWindowSeconds()
  {
    return $this->connectionRatelimitWindowSeconds;
  }
  
  public function setDeploymentModel($deploymentModel)
  {
    $this->deploymentModel = $deploymentModel;
  }
  
  public function getDeploymentModel()
  {
    return $this->deploymentModel;
  }
  
  public function setDeploymentModelMigrationState($deploymentModelMigrationState)
  {
    $this->deploymentModelMigrationState = $deploymentModelMigrationState;
  }
  
  public function getDeploymentModelMigrationState()
  {
    return $this->deploymentModelMigrationState;
  }
  
  public function setHpaConfig(GoogleCloudConnectorsV1HPAConfig $hpaConfig)
  {
    $this->hpaConfig = $hpaConfig;
  }
  
  public function getHpaConfig()
  {
    return $this->hpaConfig;
  }
  
  public function setInternalclientRatelimitThreshold($internalclientRatelimitThreshold)
  {
    $this->internalclientRatelimitThreshold = $internalclientRatelimitThreshold;
  }
  
  public function getInternalclientRatelimitThreshold()
  {
    return $this->internalclientRatelimitThreshold;
  }
  
  public function setMaxInstanceRequestConcurrency($maxInstanceRequestConcurrency)
  {
    $this->maxInstanceRequestConcurrency = $maxInstanceRequestConcurrency;
  }
  
  public function getMaxInstanceRequestConcurrency()
  {
    return $this->maxInstanceRequestConcurrency;
  }
  
  public function setRatelimitThreshold($ratelimitThreshold)
  {
    $this->ratelimitThreshold = $ratelimitThreshold;
  }
  
  public function getRatelimitThreshold()
  {
    return $this->ratelimitThreshold;
  }
  
  public function setResourceLimits(GoogleCloudConnectorsV1ResourceLimits $resourceLimits)
  {
    $this->resourceLimits = $resourceLimits;
  }
  
  public function getResourceLimits()
  {
    return $this->resourceLimits;
  }
  
  public function setResourceRequests(GoogleCloudConnectorsV1ResourceRequests $resourceRequests)
  {
    $this->resourceRequests = $resourceRequests;
  }
  
  public function getResourceRequests()
  {
    return $this->resourceRequests;
  }
  
  public function setSharedDeployment($sharedDeployment)
  {
    $this->sharedDeployment = $sharedDeployment;
  }
  
  public function getSharedDeployment()
  {
    return $this->sharedDeployment;
  }
  
  public function setTlsMigrationState($tlsMigrationState)
  {
    $this->tlsMigrationState = $tlsMigrationState;
  }
  
  public function getTlsMigrationState()
  {
    return $this->tlsMigrationState;
  }
}


class_alias(GoogleCloudConnectorsV1ConnectorVersionInfraConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1ConnectorVersionInfraConfig');
