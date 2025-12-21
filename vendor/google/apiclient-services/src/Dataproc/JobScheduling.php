<?php


namespace Google\Service\Dataproc;

class JobScheduling extends \Google\Model
{
  
  public $maxFailuresPerHour;
  
  public $maxFailuresTotal;

  
  public function setMaxFailuresPerHour($maxFailuresPerHour)
  {
    $this->maxFailuresPerHour = $maxFailuresPerHour;
  }
  
  public function getMaxFailuresPerHour()
  {
    return $this->maxFailuresPerHour;
  }
  
  public function setMaxFailuresTotal($maxFailuresTotal)
  {
    $this->maxFailuresTotal = $maxFailuresTotal;
  }
  
  public function getMaxFailuresTotal()
  {
    return $this->maxFailuresTotal;
  }
}


class_alias(JobScheduling::class, 'Google_Service_Dataproc_JobScheduling');
