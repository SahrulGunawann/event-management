<?php


namespace Google\Service\Backupdr;

class CloudSqlInstanceInitializationConfig extends \Google\Model
{
  
  public const EDITION_EDITION_UNSPECIFIED = 'EDITION_UNSPECIFIED';
  
  public const EDITION_ENTERPRISE = 'ENTERPRISE';
  
  public const EDITION_ENTERPRISE_PLUS = 'ENTERPRISE_PLUS';
  
  public $edition;

  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
}


class_alias(CloudSqlInstanceInitializationConfig::class, 'Google_Service_Backupdr_CloudSqlInstanceInitializationConfig');
