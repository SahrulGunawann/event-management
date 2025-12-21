<?php


namespace Google\Service\OracleDatabase;

class FailoverAutonomousDatabaseRequest extends \Google\Model
{
  
  public $peerAutonomousDatabase;

  
  public function setPeerAutonomousDatabase($peerAutonomousDatabase)
  {
    $this->peerAutonomousDatabase = $peerAutonomousDatabase;
  }
  
  public function getPeerAutonomousDatabase()
  {
    return $this->peerAutonomousDatabase;
  }
}


class_alias(FailoverAutonomousDatabaseRequest::class, 'Google_Service_OracleDatabase_FailoverAutonomousDatabaseRequest');
