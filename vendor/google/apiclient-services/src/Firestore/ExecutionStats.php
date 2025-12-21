<?php


namespace Google\Service\Firestore;

class ExecutionStats extends \Google\Model
{
  
  public $debugStats;
  
  public $executionDuration;
  
  public $readOperations;
  
  public $resultsReturned;

  
  public function setDebugStats($debugStats)
  {
    $this->debugStats = $debugStats;
  }
  
  public function getDebugStats()
  {
    return $this->debugStats;
  }
  
  public function setExecutionDuration($executionDuration)
  {
    $this->executionDuration = $executionDuration;
  }
  
  public function getExecutionDuration()
  {
    return $this->executionDuration;
  }
  
  public function setReadOperations($readOperations)
  {
    $this->readOperations = $readOperations;
  }
  
  public function getReadOperations()
  {
    return $this->readOperations;
  }
  
  public function setResultsReturned($resultsReturned)
  {
    $this->resultsReturned = $resultsReturned;
  }
  
  public function getResultsReturned()
  {
    return $this->resultsReturned;
  }
}


class_alias(ExecutionStats::class, 'Google_Service_Firestore_ExecutionStats');
