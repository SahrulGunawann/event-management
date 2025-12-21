<?php


namespace Google\Service\NetAppFiles;

class ValidateDirectoryServiceRequest extends \Google\Model
{
  
  public const DIRECTORY_SERVICE_TYPE_DIRECTORY_SERVICE_TYPE_UNSPECIFIED = 'DIRECTORY_SERVICE_TYPE_UNSPECIFIED';
  
  public const DIRECTORY_SERVICE_TYPE_ACTIVE_DIRECTORY = 'ACTIVE_DIRECTORY';
  
  public $directoryServiceType;

  
  public function setDirectoryServiceType($directoryServiceType)
  {
    $this->directoryServiceType = $directoryServiceType;
  }
  
  public function getDirectoryServiceType()
  {
    return $this->directoryServiceType;
  }
}


class_alias(ValidateDirectoryServiceRequest::class, 'Google_Service_NetAppFiles_ValidateDirectoryServiceRequest');
