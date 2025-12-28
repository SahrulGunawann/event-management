<?php


namespace Google\Service\SASPortalTesting;

class SasPortalMigrateOrganizationMetadata extends \Google\Model
{
  
  public const OPERATION_STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const OPERATION_STATE_OPERATION_STATE_PENDING = 'OPERATION_STATE_PENDING';
  
  public const OPERATION_STATE_OPERATION_STATE_RUNNING = 'OPERATION_STATE_RUNNING';
  
  public const OPERATION_STATE_OPERATION_STATE_SUCCEEDED = 'OPERATION_STATE_SUCCEEDED';
  
  public const OPERATION_STATE_OPERATION_STATE_FAILED = 'OPERATION_STATE_FAILED';
  
  public $operationState;

  
  public function setOperationState($operationState)
  {
    $this->operationState = $operationState;
  }
  
  public function getOperationState()
  {
    return $this->operationState;
  }
}


class_alias(SasPortalMigrateOrganizationMetadata::class, 'Google_Service_SASPortalTesting_SasPortalMigrateOrganizationMetadata');
