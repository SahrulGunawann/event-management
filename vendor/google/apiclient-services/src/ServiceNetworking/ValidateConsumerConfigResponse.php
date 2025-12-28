<?php


namespace Google\Service\ServiceNetworking;

class ValidateConsumerConfigResponse extends \Google\Collection
{
  public const VALIDATION_ERROR_VALIDATION_ERROR_UNSPECIFIED = 'VALIDATION_ERROR_UNSPECIFIED';
  
  public const VALIDATION_ERROR_VALIDATION_NOT_REQUESTED = 'VALIDATION_NOT_REQUESTED';
  public const VALIDATION_ERROR_SERVICE_NETWORKING_NOT_ENABLED = 'SERVICE_NETWORKING_NOT_ENABLED';
  
  public const VALIDATION_ERROR_NETWORK_NOT_FOUND = 'NETWORK_NOT_FOUND';
  
  public const VALIDATION_ERROR_NETWORK_NOT_PEERED = 'NETWORK_NOT_PEERED';
  
  public const VALIDATION_ERROR_NETWORK_PEERING_DELETED = 'NETWORK_PEERING_DELETED';
  
  public const VALIDATION_ERROR_NETWORK_NOT_IN_CONSUMERS_PROJECT = 'NETWORK_NOT_IN_CONSUMERS_PROJECT';
  
  public const VALIDATION_ERROR_NETWORK_NOT_IN_CONSUMERS_HOST_PROJECT = 'NETWORK_NOT_IN_CONSUMERS_HOST_PROJECT';
  
  public const VALIDATION_ERROR_HOST_PROJECT_NOT_FOUND = 'HOST_PROJECT_NOT_FOUND';
  
  public const VALIDATION_ERROR_CONSUMER_PROJECT_NOT_SERVICE_PROJECT = 'CONSUMER_PROJECT_NOT_SERVICE_PROJECT';
  
  public const VALIDATION_ERROR_RANGES_EXHAUSTED = 'RANGES_EXHAUSTED';
  
  public const VALIDATION_ERROR_RANGES_NOT_RESERVED = 'RANGES_NOT_RESERVED';
  
  public const VALIDATION_ERROR_RANGES_DELETED_LATER = 'RANGES_DELETED_LATER';
  
  public const VALIDATION_ERROR_COMPUTE_API_NOT_ENABLED = 'COMPUTE_API_NOT_ENABLED';
  
  public const VALIDATION_ERROR_USE_PERMISSION_NOT_FOUND = 'USE_PERMISSION_NOT_FOUND';
  
  public const VALIDATION_ERROR_SN_SERVICE_AGENT_PERMISSION_DENIED_ON_CONSUMER_PROJECT = 'SN_SERVICE_AGENT_PERMISSION_DENIED_ON_CONSUMER_PROJECT';
  protected $collection_key = 'existingSubnetworkCandidates';
  protected $existingSubnetworkCandidatesType = Subnetwork::class;
  protected $existingSubnetworkCandidatesDataType = 'array';
  
  public $isValid;
  
  public $validationError;

  
  public function setExistingSubnetworkCandidates($existingSubnetworkCandidates)
  {
    $this->existingSubnetworkCandidates = $existingSubnetworkCandidates;
  }
  
  public function getExistingSubnetworkCandidates()
  {
    return $this->existingSubnetworkCandidates;
  }
  
  public function setIsValid($isValid)
  {
    $this->isValid = $isValid;
  }
  
  public function getIsValid()
  {
    return $this->isValid;
  }
  
  public function setValidationError($validationError)
  {
    $this->validationError = $validationError;
  }
  
  public function getValidationError()
  {
    return $this->validationError;
  }
}


class_alias(ValidateConsumerConfigResponse::class, 'Google_Service_ServiceNetworking_ValidateConsumerConfigResponse');
