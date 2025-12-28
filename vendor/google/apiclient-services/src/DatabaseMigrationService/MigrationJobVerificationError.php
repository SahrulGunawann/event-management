<?php


namespace Google\Service\DatabaseMigrationService;

class MigrationJobVerificationError extends \Google\Model
{
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_CONNECTION_FAILURE = 'CONNECTION_FAILURE';
  
  public const ERROR_CODE_AUTHENTICATION_FAILURE = 'AUTHENTICATION_FAILURE';
  
  public const ERROR_CODE_INVALID_CONNECTION_PROFILE_CONFIG = 'INVALID_CONNECTION_PROFILE_CONFIG';
  
  public const ERROR_CODE_VERSION_INCOMPATIBILITY = 'VERSION_INCOMPATIBILITY';
  
  public const ERROR_CODE_CONNECTION_PROFILE_TYPES_INCOMPATIBILITY = 'CONNECTION_PROFILE_TYPES_INCOMPATIBILITY';
  
  public const ERROR_CODE_NO_PGLOGICAL_INSTALLED = 'NO_PGLOGICAL_INSTALLED';
  
  public const ERROR_CODE_PGLOGICAL_NODE_ALREADY_EXISTS = 'PGLOGICAL_NODE_ALREADY_EXISTS';
  
  public const ERROR_CODE_INVALID_WAL_LEVEL = 'INVALID_WAL_LEVEL';
  
  public const ERROR_CODE_INVALID_SHARED_PRELOAD_LIBRARY = 'INVALID_SHARED_PRELOAD_LIBRARY';
  
  public const ERROR_CODE_INSUFFICIENT_MAX_REPLICATION_SLOTS = 'INSUFFICIENT_MAX_REPLICATION_SLOTS';
  
  public const ERROR_CODE_INSUFFICIENT_MAX_WAL_SENDERS = 'INSUFFICIENT_MAX_WAL_SENDERS';
  
  public const ERROR_CODE_INSUFFICIENT_MAX_WORKER_PROCESSES = 'INSUFFICIENT_MAX_WORKER_PROCESSES';
  
  public const ERROR_CODE_UNSUPPORTED_EXTENSIONS = 'UNSUPPORTED_EXTENSIONS';
  
  public const ERROR_CODE_UNSUPPORTED_MIGRATION_TYPE = 'UNSUPPORTED_MIGRATION_TYPE';
  
  public const ERROR_CODE_INVALID_RDS_LOGICAL_REPLICATION = 'INVALID_RDS_LOGICAL_REPLICATION';
  
  public const ERROR_CODE_UNSUPPORTED_GTID_MODE = 'UNSUPPORTED_GTID_MODE';
  
  public const ERROR_CODE_UNSUPPORTED_TABLE_DEFINITION = 'UNSUPPORTED_TABLE_DEFINITION';
  
  public const ERROR_CODE_UNSUPPORTED_DEFINER = 'UNSUPPORTED_DEFINER';
  
  public const ERROR_CODE_CANT_RESTART_RUNNING_MIGRATION = 'CANT_RESTART_RUNNING_MIGRATION';
  
  public const ERROR_CODE_SOURCE_ALREADY_SETUP = 'SOURCE_ALREADY_SETUP';
  
  public const ERROR_CODE_TABLES_WITH_LIMITED_SUPPORT = 'TABLES_WITH_LIMITED_SUPPORT';
  
  public const ERROR_CODE_UNSUPPORTED_DATABASE_LOCALE = 'UNSUPPORTED_DATABASE_LOCALE';
  
  public const ERROR_CODE_UNSUPPORTED_DATABASE_FDW_CONFIG = 'UNSUPPORTED_DATABASE_FDW_CONFIG';
  
  public const ERROR_CODE_ERROR_RDBMS = 'ERROR_RDBMS';
  
  public const ERROR_CODE_SOURCE_SIZE_EXCEEDS_THRESHOLD = 'SOURCE_SIZE_EXCEEDS_THRESHOLD';
  
  public const ERROR_CODE_EXISTING_CONFLICTING_DATABASES = 'EXISTING_CONFLICTING_DATABASES';
  
  public const ERROR_CODE_PARALLEL_IMPORT_INSUFFICIENT_PRIVILEGE = 'PARALLEL_IMPORT_INSUFFICIENT_PRIVILEGE';
  
  public const ERROR_CODE_EXISTING_DATA = 'EXISTING_DATA';
  
  public const ERROR_CODE_SOURCE_MAX_SUBSCRIPTIONS = 'SOURCE_MAX_SUBSCRIPTIONS';
  
  public $errorCode;
  
  public $errorDetailMessage;
  
  public $errorMessage;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrorDetailMessage($errorDetailMessage)
  {
    $this->errorDetailMessage = $errorDetailMessage;
  }
  
  public function getErrorDetailMessage()
  {
    return $this->errorDetailMessage;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
}


class_alias(MigrationJobVerificationError::class, 'Google_Service_DatabaseMigrationService_MigrationJobVerificationError');
