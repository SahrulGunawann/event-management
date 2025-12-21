<?php


namespace Google\Service\Dataproc;

class StagesSummary extends \Google\Model
{
  
  public $applicationId;
  
  public $numActiveStages;
  
  public $numCompletedStages;
  
  public $numFailedStages;
  
  public $numPendingStages;
  
  public $numSkippedStages;

  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setNumActiveStages($numActiveStages)
  {
    $this->numActiveStages = $numActiveStages;
  }
  
  public function getNumActiveStages()
  {
    return $this->numActiveStages;
  }
  
  public function setNumCompletedStages($numCompletedStages)
  {
    $this->numCompletedStages = $numCompletedStages;
  }
  
  public function getNumCompletedStages()
  {
    return $this->numCompletedStages;
  }
  
  public function setNumFailedStages($numFailedStages)
  {
    $this->numFailedStages = $numFailedStages;
  }
  
  public function getNumFailedStages()
  {
    return $this->numFailedStages;
  }
  
  public function setNumPendingStages($numPendingStages)
  {
    $this->numPendingStages = $numPendingStages;
  }
  
  public function getNumPendingStages()
  {
    return $this->numPendingStages;
  }
  
  public function setNumSkippedStages($numSkippedStages)
  {
    $this->numSkippedStages = $numSkippedStages;
  }
  
  public function getNumSkippedStages()
  {
    return $this->numSkippedStages;
  }
}


class_alias(StagesSummary::class, 'Google_Service_Dataproc_StagesSummary');
