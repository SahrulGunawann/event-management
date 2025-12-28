<?php


namespace Google\Service\FirebaseML;

class ModelOperationMetadata extends \Google\Model
{
  
  public const BASIC_OPERATION_STATUS_BASIC_OPERATION_STATUS_UNSPECIFIED = 'BASIC_OPERATION_STATUS_UNSPECIFIED';
  
  public const BASIC_OPERATION_STATUS_BASIC_OPERATION_STATUS_UPLOADING = 'BASIC_OPERATION_STATUS_UPLOADING';
  
  public const BASIC_OPERATION_STATUS_BASIC_OPERATION_STATUS_VERIFYING = 'BASIC_OPERATION_STATUS_VERIFYING';
  
  public $basicOperationStatus;
  
  public $name;

  
  public function setBasicOperationStatus($basicOperationStatus)
  {
    $this->basicOperationStatus = $basicOperationStatus;
  }
  
  public function getBasicOperationStatus()
  {
    return $this->basicOperationStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ModelOperationMetadata::class, 'Google_Service_FirebaseML_ModelOperationMetadata');
