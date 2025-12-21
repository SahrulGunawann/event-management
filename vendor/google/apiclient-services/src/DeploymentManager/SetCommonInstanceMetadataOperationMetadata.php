<?php


namespace Google\Service\DeploymentManager;

class SetCommonInstanceMetadataOperationMetadata extends \Google\Model
{
  
  public $clientOperationId;
  protected $perLocationOperationsType = SetCommonInstanceMetadataOperationMetadataPerLocationOperationInfo::class;
  protected $perLocationOperationsDataType = 'map';

  
  public function setClientOperationId($clientOperationId)
  {
    $this->clientOperationId = $clientOperationId;
  }
  
  public function getClientOperationId()
  {
    return $this->clientOperationId;
  }
  
  public function setPerLocationOperations($perLocationOperations)
  {
    $this->perLocationOperations = $perLocationOperations;
  }
  
  public function getPerLocationOperations()
  {
    return $this->perLocationOperations;
  }
}


class_alias(SetCommonInstanceMetadataOperationMetadata::class, 'Google_Service_DeploymentManager_SetCommonInstanceMetadataOperationMetadata');
