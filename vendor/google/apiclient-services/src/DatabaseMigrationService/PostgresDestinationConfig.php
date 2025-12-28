<?php


namespace Google\Service\DatabaseMigrationService;

class PostgresDestinationConfig extends \Google\Model
{
  
  public $maxConcurrentConnections;
  
  public $transactionTimeout;

  
  public function setMaxConcurrentConnections($maxConcurrentConnections)
  {
    $this->maxConcurrentConnections = $maxConcurrentConnections;
  }
  
  public function getMaxConcurrentConnections()
  {
    return $this->maxConcurrentConnections;
  }
  
  public function setTransactionTimeout($transactionTimeout)
  {
    $this->transactionTimeout = $transactionTimeout;
  }
  
  public function getTransactionTimeout()
  {
    return $this->transactionTimeout;
  }
}


class_alias(PostgresDestinationConfig::class, 'Google_Service_DatabaseMigrationService_PostgresDestinationConfig');
