<?php


namespace Google\Service\BeyondCorp;

class ConnectionDetails extends \Google\Collection
{
  protected $collection_key = 'recentMigVms';
  protected $connectionType = Connection::class;
  protected $connectionDataType = '';
  
  public $recentMigVms;

  
  public function setConnection(Connection $connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setRecentMigVms($recentMigVms)
  {
    $this->recentMigVms = $recentMigVms;
  }
  
  public function getRecentMigVms()
  {
    return $this->recentMigVms;
  }
}


class_alias(ConnectionDetails::class, 'Google_Service_BeyondCorp_ConnectionDetails');
