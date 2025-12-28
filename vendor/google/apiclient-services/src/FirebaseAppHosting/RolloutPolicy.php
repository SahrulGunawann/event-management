<?php


namespace Google\Service\FirebaseAppHosting;

class RolloutPolicy extends \Google\Model
{
  
  public $codebaseBranch;
  
  public $disabled;
  
  public $disabledTime;

  
  public function setCodebaseBranch($codebaseBranch)
  {
    $this->codebaseBranch = $codebaseBranch;
  }
  
  public function getCodebaseBranch()
  {
    return $this->codebaseBranch;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDisabledTime($disabledTime)
  {
    $this->disabledTime = $disabledTime;
  }
  
  public function getDisabledTime()
  {
    return $this->disabledTime;
  }
}


class_alias(RolloutPolicy::class, 'Google_Service_FirebaseAppHosting_RolloutPolicy');
