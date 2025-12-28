<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Connection extends \Google\Collection
{
  
  public const STATE_CONNECTION_STATE_UNSPECIFIED = 'CONNECTION_STATE_UNSPECIFIED';
  
  public const STATE_MISSING_CREDENTIALS = 'MISSING_CREDENTIALS';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_ERROR = 'ERROR';
  protected $collection_key = 'errors';
  protected $cloudSqlType = GooglePrivacyDlpV2CloudSqlProperties::class;
  protected $cloudSqlDataType = '';
  protected $errorsType = GooglePrivacyDlpV2Error::class;
  protected $errorsDataType = 'array';
  
  public $name;
  
  public $state;

  
  public function setCloudSql(GooglePrivacyDlpV2CloudSqlProperties $cloudSql)
  {
    $this->cloudSql = $cloudSql;
  }
  
  public function getCloudSql()
  {
    return $this->cloudSql;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GooglePrivacyDlpV2Connection::class, 'Google_Service_DLP_GooglePrivacyDlpV2Connection');
