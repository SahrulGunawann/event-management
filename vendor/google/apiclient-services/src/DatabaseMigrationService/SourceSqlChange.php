<?php


namespace Google\Service\DatabaseMigrationService;

class SourceSqlChange extends \Google\Model
{
  
  public $sqlCode;

  
  public function setSqlCode($sqlCode)
  {
    $this->sqlCode = $sqlCode;
  }
  
  public function getSqlCode()
  {
    return $this->sqlCode;
  }
}


class_alias(SourceSqlChange::class, 'Google_Service_DatabaseMigrationService_SourceSqlChange');
