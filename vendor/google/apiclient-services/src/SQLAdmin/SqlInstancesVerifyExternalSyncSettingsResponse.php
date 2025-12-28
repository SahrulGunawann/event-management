<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesVerifyExternalSyncSettingsResponse extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $errorsType = SqlExternalSyncSettingError::class;
  protected $errorsDataType = 'array';
  
  public $kind;
  protected $warningsType = SqlExternalSyncSettingError::class;
  protected $warningsDataType = 'array';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(SqlInstancesVerifyExternalSyncSettingsResponse::class, 'Google_Service_SQLAdmin_SqlInstancesVerifyExternalSyncSettingsResponse');
