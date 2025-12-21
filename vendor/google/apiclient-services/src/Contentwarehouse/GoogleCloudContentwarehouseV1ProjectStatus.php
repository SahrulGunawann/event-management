<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ProjectStatus extends \Google\Model
{
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_UNKNOWN = 'ACL_MODE_UNKNOWN';
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_UNIVERSAL_ACCESS = 'ACL_MODE_UNIVERSAL_ACCESS';
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_BYOID = 'ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_BYOID';
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_GCI = 'ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_GCI';
  
  public const DATABASE_TYPE_DB_UNKNOWN = 'DB_UNKNOWN';
  
  public const DATABASE_TYPE_DB_INFRA_SPANNER = 'DB_INFRA_SPANNER';
  
  public const DATABASE_TYPE_DB_CLOUD_SQL_POSTGRES = 'DB_CLOUD_SQL_POSTGRES';
  
  public const STATE_PROJECT_STATE_UNSPECIFIED = 'PROJECT_STATE_UNSPECIFIED';
  
  public const STATE_PROJECT_STATE_PENDING = 'PROJECT_STATE_PENDING';
  
  public const STATE_PROJECT_STATE_COMPLETED = 'PROJECT_STATE_COMPLETED';
  
  public const STATE_PROJECT_STATE_FAILED = 'PROJECT_STATE_FAILED';
  
  public const STATE_PROJECT_STATE_DELETING = 'PROJECT_STATE_DELETING';
  
  public const STATE_PROJECT_STATE_DELETING_FAILED = 'PROJECT_STATE_DELETING_FAILED';
  
  public const STATE_PROJECT_STATE_DELETED = 'PROJECT_STATE_DELETED';
  
  public const STATE_PROJECT_STATE_NOT_FOUND = 'PROJECT_STATE_NOT_FOUND';
  
  public $accessControlMode;
  
  public $databaseType;
  
  public $documentCreatorDefaultRole;
  
  public $location;
  
  public $qaEnabled;
  
  public $state;

  
  public function setAccessControlMode($accessControlMode)
  {
    $this->accessControlMode = $accessControlMode;
  }
  
  public function getAccessControlMode()
  {
    return $this->accessControlMode;
  }
  
  public function setDatabaseType($databaseType)
  {
    $this->databaseType = $databaseType;
  }
  
  public function getDatabaseType()
  {
    return $this->databaseType;
  }
  
  public function setDocumentCreatorDefaultRole($documentCreatorDefaultRole)
  {
    $this->documentCreatorDefaultRole = $documentCreatorDefaultRole;
  }
  
  public function getDocumentCreatorDefaultRole()
  {
    return $this->documentCreatorDefaultRole;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setQaEnabled($qaEnabled)
  {
    $this->qaEnabled = $qaEnabled;
  }
  
  public function getQaEnabled()
  {
    return $this->qaEnabled;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudContentwarehouseV1ProjectStatus::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ProjectStatus');
