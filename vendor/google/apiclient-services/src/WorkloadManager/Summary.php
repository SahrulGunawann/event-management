<?php


namespace Google\Service\WorkloadManager;

class Summary extends \Google\Model
{
  
  public $failures;
  
  public $newFailures;
  
  public $newFixes;

  
  public function setFailures($failures)
  {
    $this->failures = $failures;
  }
  
  public function getFailures()
  {
    return $this->failures;
  }
  
  public function setNewFailures($newFailures)
  {
    $this->newFailures = $newFailures;
  }
  
  public function getNewFailures()
  {
    return $this->newFailures;
  }
  
  public function setNewFixes($newFixes)
  {
    $this->newFixes = $newFixes;
  }
  
  public function getNewFixes()
  {
    return $this->newFixes;
  }
}


class_alias(Summary::class, 'Google_Service_WorkloadManager_Summary');
