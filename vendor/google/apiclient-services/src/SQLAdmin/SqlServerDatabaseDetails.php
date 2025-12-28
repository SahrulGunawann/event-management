<?php


namespace Google\Service\SQLAdmin;

class SqlServerDatabaseDetails extends \Google\Model
{
  
  public $compatibilityLevel;
  
  public $recoveryModel;

  
  public function setCompatibilityLevel($compatibilityLevel)
  {
    $this->compatibilityLevel = $compatibilityLevel;
  }
  
  public function getCompatibilityLevel()
  {
    return $this->compatibilityLevel;
  }
  
  public function setRecoveryModel($recoveryModel)
  {
    $this->recoveryModel = $recoveryModel;
  }
  
  public function getRecoveryModel()
  {
    return $this->recoveryModel;
  }
}


class_alias(SqlServerDatabaseDetails::class, 'Google_Service_SQLAdmin_SqlServerDatabaseDetails');
