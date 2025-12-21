<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerEncryptionOptions extends \Google\Model
{
  
  public $certPath;
  
  public $pvkPassword;
  
  public $pvkPath;

  
  public function setCertPath($certPath)
  {
    $this->certPath = $certPath;
  }
  
  public function getCertPath()
  {
    return $this->certPath;
  }
  
  public function setPvkPassword($pvkPassword)
  {
    $this->pvkPassword = $pvkPassword;
  }
  
  public function getPvkPassword()
  {
    return $this->pvkPassword;
  }
  
  public function setPvkPath($pvkPath)
  {
    $this->pvkPath = $pvkPath;
  }
  
  public function getPvkPath()
  {
    return $this->pvkPath;
  }
}


class_alias(SqlServerEncryptionOptions::class, 'Google_Service_DatabaseMigrationService_SqlServerEncryptionOptions');
