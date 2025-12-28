<?php


namespace Google\Service\CloudAlloyDBAdmin;

class Stats extends \Google\Model
{
  
  public $failed;
  
  public $notStarted;
  
  public $ongoing;
  
  public $success;

  
  public function setFailed($failed)
  {
    $this->failed = $failed;
  }
  
  public function getFailed()
  {
    return $this->failed;
  }
  
  public function setNotStarted($notStarted)
  {
    $this->notStarted = $notStarted;
  }
  
  public function getNotStarted()
  {
    return $this->notStarted;
  }
  
  public function setOngoing($ongoing)
  {
    $this->ongoing = $ongoing;
  }
  
  public function getOngoing()
  {
    return $this->ongoing;
  }
  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
}


class_alias(Stats::class, 'Google_Service_CloudAlloyDBAdmin_Stats');
