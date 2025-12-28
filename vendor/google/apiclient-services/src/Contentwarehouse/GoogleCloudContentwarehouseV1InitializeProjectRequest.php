<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1InitializeProjectRequest extends \Google\Model
{
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_UNKNOWN = 'ACL_MODE_UNKNOWN';
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_UNIVERSAL_ACCESS = 'ACL_MODE_UNIVERSAL_ACCESS';
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_BYOID = 'ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_BYOID';
  
  public const ACCESS_CONTROL_MODE_ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_GCI = 'ACL_MODE_DOCUMENT_LEVEL_ACCESS_CONTROL_GCI';
  
  public const DATABASE_TYPE_DB_UNKNOWN = 'DB_UNKNOWN';
  
  public const DATABASE_TYPE_DB_INFRA_SPANNER = 'DB_INFRA_SPANNER';
  
  public const DATABASE_TYPE_DB_CLOUD_SQL_POSTGRES = 'DB_CLOUD_SQL_POSTGRES';
  
  public const DOCUMENT_CREATOR_DEFAULT_ROLE_DOCUMENT_CREATOR_DEFAULT_ROLE_UNSPECIFIED = 'DOCUMENT_CREATOR_DEFAULT_ROLE_UNSPECIFIED';
  
  public const DOCUMENT_CREATOR_DEFAULT_ROLE_DOCUMENT_ADMIN = 'DOCUMENT_ADMIN';
  
  public const DOCUMENT_CREATOR_DEFAULT_ROLE_DOCUMENT_EDITOR = 'DOCUMENT_EDITOR';
  
  public const DOCUMENT_CREATOR_DEFAULT_ROLE_DOCUMENT_VIEWER = 'DOCUMENT_VIEWER';
  
  public $accessControlMode;
  
  public $databaseType;
  
  public $documentCreatorDefaultRole;
  
  public $enableCalUserEmailLogging;
  
  public $kmsKey;

  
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
  
  public function setEnableCalUserEmailLogging($enableCalUserEmailLogging)
  {
    $this->enableCalUserEmailLogging = $enableCalUserEmailLogging;
  }
  
  public function getEnableCalUserEmailLogging()
  {
    return $this->enableCalUserEmailLogging;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(GoogleCloudContentwarehouseV1InitializeProjectRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1InitializeProjectRequest');
