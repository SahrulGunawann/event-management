<?php


namespace Google\Service\Dataproc;

class AppSummary extends \Google\Model
{
  
  public $numCompletedJobs;
  
  public $numCompletedStages;

  
  public function setNumCompletedJobs($numCompletedJobs)
  {
    $this->numCompletedJobs = $numCompletedJobs;
  }
  
  public function getNumCompletedJobs()
  {
    return $this->numCompletedJobs;
  }
  
  public function setNumCompletedStages($numCompletedStages)
  {
    $this->numCompletedStages = $numCompletedStages;
  }
  
  public function getNumCompletedStages()
  {
    return $this->numCompletedStages;
  }
}


class_alias(AppSummary::class, 'Google_Service_Dataproc_AppSummary');
