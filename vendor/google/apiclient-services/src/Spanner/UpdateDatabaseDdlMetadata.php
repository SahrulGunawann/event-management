<?php


namespace Google\Service\Spanner;

class UpdateDatabaseDdlMetadata extends \Google\Collection
{
  protected $collection_key = 'statements';
  protected $actionsType = DdlStatementActionInfo::class;
  protected $actionsDataType = 'array';
  
  public $commitTimestamps;
  
  public $database;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = 'array';
  
  public $statements;
  
  public $throttled;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setCommitTimestamps($commitTimestamps)
  {
    $this->commitTimestamps = $commitTimestamps;
  }
  
  public function getCommitTimestamps()
  {
    return $this->commitTimestamps;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setProgress($progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setStatements($statements)
  {
    $this->statements = $statements;
  }
  
  public function getStatements()
  {
    return $this->statements;
  }
  
  public function setThrottled($throttled)
  {
    $this->throttled = $throttled;
  }
  
  public function getThrottled()
  {
    return $this->throttled;
  }
}


class_alias(UpdateDatabaseDdlMetadata::class, 'Google_Service_Spanner_UpdateDatabaseDdlMetadata');
