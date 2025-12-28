<?php


namespace Google\Service\Spanner;

class OptimizeRestoredDatabaseMetadata extends \Google\Model
{
  
  public $name;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProgress(OperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
}


class_alias(OptimizeRestoredDatabaseMetadata::class, 'Google_Service_Spanner_OptimizeRestoredDatabaseMetadata');
