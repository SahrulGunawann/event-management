<?php


namespace Google\Service\Compute;

class InstanceGroupManagerActionsSummary extends \Google\Model
{
  
  public $abandoning;
  
  public $creating;
  
  public $creatingWithoutRetries;
  
  public $deleting;
  
  public $none;
  
  public $recreating;
  
  public $refreshing;
  
  public $restarting;
  
  public $resuming;
  
  public $starting;
  
  public $stopping;
  
  public $suspending;
  
  public $verifying;

  
  public function setAbandoning($abandoning)
  {
    $this->abandoning = $abandoning;
  }
  
  public function getAbandoning()
  {
    return $this->abandoning;
  }
  
  public function setCreating($creating)
  {
    $this->creating = $creating;
  }
  
  public function getCreating()
  {
    return $this->creating;
  }
  
  public function setCreatingWithoutRetries($creatingWithoutRetries)
  {
    $this->creatingWithoutRetries = $creatingWithoutRetries;
  }
  
  public function getCreatingWithoutRetries()
  {
    return $this->creatingWithoutRetries;
  }
  
  public function setDeleting($deleting)
  {
    $this->deleting = $deleting;
  }
  
  public function getDeleting()
  {
    return $this->deleting;
  }
  
  public function setNone($none)
  {
    $this->none = $none;
  }
  
  public function getNone()
  {
    return $this->none;
  }
  
  public function setRecreating($recreating)
  {
    $this->recreating = $recreating;
  }
  
  public function getRecreating()
  {
    return $this->recreating;
  }
  
  public function setRefreshing($refreshing)
  {
    $this->refreshing = $refreshing;
  }
  
  public function getRefreshing()
  {
    return $this->refreshing;
  }
  
  public function setRestarting($restarting)
  {
    $this->restarting = $restarting;
  }
  
  public function getRestarting()
  {
    return $this->restarting;
  }
  
  public function setResuming($resuming)
  {
    $this->resuming = $resuming;
  }
  
  public function getResuming()
  {
    return $this->resuming;
  }
  
  public function setStarting($starting)
  {
    $this->starting = $starting;
  }
  
  public function getStarting()
  {
    return $this->starting;
  }
  
  public function setStopping($stopping)
  {
    $this->stopping = $stopping;
  }
  
  public function getStopping()
  {
    return $this->stopping;
  }
  
  public function setSuspending($suspending)
  {
    $this->suspending = $suspending;
  }
  
  public function getSuspending()
  {
    return $this->suspending;
  }
  
  public function setVerifying($verifying)
  {
    $this->verifying = $verifying;
  }
  
  public function getVerifying()
  {
    return $this->verifying;
  }
}


class_alias(InstanceGroupManagerActionsSummary::class, 'Google_Service_Compute_InstanceGroupManagerActionsSummary');
