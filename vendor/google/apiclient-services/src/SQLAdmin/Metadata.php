<?php


namespace Google\Service\SQLAdmin;

class Metadata extends \Google\Model
{
  
  public $sqlStatementExecutionTime;

  
  public function setSqlStatementExecutionTime($sqlStatementExecutionTime)
  {
    $this->sqlStatementExecutionTime = $sqlStatementExecutionTime;
  }
  
  public function getSqlStatementExecutionTime()
  {
    return $this->sqlStatementExecutionTime;
  }
}


class_alias(Metadata::class, 'Google_Service_SQLAdmin_Metadata');
