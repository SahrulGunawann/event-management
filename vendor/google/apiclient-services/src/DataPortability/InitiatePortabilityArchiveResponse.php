<?php


namespace Google\Service\DataPortability;

class InitiatePortabilityArchiveResponse extends \Google\Model
{
  
  public const ACCESS_TYPE_ACCESS_TYPE_UNSPECIFIED = 'ACCESS_TYPE_UNSPECIFIED';
  
  public const ACCESS_TYPE_ACCESS_TYPE_ONE_TIME = 'ACCESS_TYPE_ONE_TIME';
  
  public const ACCESS_TYPE_ACCESS_TYPE_TIME_BASED = 'ACCESS_TYPE_TIME_BASED';
  
  public $accessType;
  
  public $archiveJobId;

  
  public function setAccessType($accessType)
  {
    $this->accessType = $accessType;
  }
  
  public function getAccessType()
  {
    return $this->accessType;
  }
  
  public function setArchiveJobId($archiveJobId)
  {
    $this->archiveJobId = $archiveJobId;
  }
  
  public function getArchiveJobId()
  {
    return $this->archiveJobId;
  }
}


class_alias(InitiatePortabilityArchiveResponse::class, 'Google_Service_DataPortability_InitiatePortabilityArchiveResponse');
