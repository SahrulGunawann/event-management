<?php


namespace Google\Service\Spanner;

class MoveInstanceRequest extends \Google\Collection
{
  protected $collection_key = 'targetDatabaseMoveConfigs';
  
  public $targetConfig;
  protected $targetDatabaseMoveConfigsType = DatabaseMoveConfig::class;
  protected $targetDatabaseMoveConfigsDataType = 'array';

  
  public function setTargetConfig($targetConfig)
  {
    $this->targetConfig = $targetConfig;
  }
  
  public function getTargetConfig()
  {
    return $this->targetConfig;
  }
  
  public function setTargetDatabaseMoveConfigs($targetDatabaseMoveConfigs)
  {
    $this->targetDatabaseMoveConfigs = $targetDatabaseMoveConfigs;
  }
  
  public function getTargetDatabaseMoveConfigs()
  {
    return $this->targetDatabaseMoveConfigs;
  }
}


class_alias(MoveInstanceRequest::class, 'Google_Service_Spanner_MoveInstanceRequest');
