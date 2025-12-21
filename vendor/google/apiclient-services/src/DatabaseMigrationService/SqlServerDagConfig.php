<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerDagConfig extends \Google\Model
{
  
  public $linkedServer;
  
  public $sourceAg;

  
  public function setLinkedServer($linkedServer)
  {
    $this->linkedServer = $linkedServer;
  }
  
  public function getLinkedServer()
  {
    return $this->linkedServer;
  }
  
  public function setSourceAg($sourceAg)
  {
    $this->sourceAg = $sourceAg;
  }
  
  public function getSourceAg()
  {
    return $this->sourceAg;
  }
}


class_alias(SqlServerDagConfig::class, 'Google_Service_DatabaseMigrationService_SqlServerDagConfig');
