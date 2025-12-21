<?php


namespace Google\Service\GKEOnPrem;

class ValidationCheckResult extends \Google\Model
{
  
  public const STATE_STATE_UNKNOWN = 'STATE_UNKNOWN';
  
  public const STATE_STATE_FAILURE = 'STATE_FAILURE';
  
  public const STATE_STATE_SKIPPED = 'STATE_SKIPPED';
  
  public const STATE_STATE_FATAL = 'STATE_FATAL';
  
  public const STATE_STATE_WARNING = 'STATE_WARNING';
  
  public $category;
  
  public $description;
  
  public $details;
  
  public $reason;
  
  public $state;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ValidationCheckResult::class, 'Google_Service_GKEOnPrem_ValidationCheckResult');
