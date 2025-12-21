<?php


namespace Google\Service\OracleDatabase;

class SwitchoverAutonomousDatabaseRequest extends \Google\Model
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


class_alias(SwitchoverAutonomousDatabaseRequest::class, 'Google_Service_OracleDatabase_SwitchoverAutonomousDatabaseRequest');
