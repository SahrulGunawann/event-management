<?php


namespace Google\Service\OracleDatabase;

class RestoreAutonomousDatabaseRequest extends \Google\Model
{
  
  public $restoreTime;

  
  public function setRestoreTime($restoreTime)
  {
    $this->restoreTime = $restoreTime;
  }
  
  public function getRestoreTime()
  {
    return $this->restoreTime;
  }
}


class_alias(RestoreAutonomousDatabaseRequest::class, 'Google_Service_OracleDatabase_RestoreAutonomousDatabaseRequest');
