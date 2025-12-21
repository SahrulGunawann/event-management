<?php


namespace Google\Service\CloudAlloyDBAdmin;

class MigrationSource extends \Google\Model
{
  
  public const SOURCE_TYPE_MIGRATION_SOURCE_TYPE_UNSPECIFIED = 'MIGRATION_SOURCE_TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_DMS = 'DMS';
  
  public $hostPort;
  
  public $referenceId;
  
  public $sourceType;

  
  public function setHostPort($hostPort)
  {
    $this->hostPort = $hostPort;
  }
  
  public function getHostPort()
  {
    return $this->hostPort;
  }
  
  public function setReferenceId($referenceId)
  {
    $this->referenceId = $referenceId;
  }
  
  public function getReferenceId()
  {
    return $this->referenceId;
  }
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(MigrationSource::class, 'Google_Service_CloudAlloyDBAdmin_MigrationSource');
