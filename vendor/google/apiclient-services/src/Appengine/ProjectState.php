<?php


namespace Google\Service\Appengine;

class ProjectState extends \Google\Model
{
  protected $currentReasonsType = Reasons::class;
  protected $currentReasonsDataType = '';
  protected $previousReasonsType = Reasons::class;
  protected $previousReasonsDataType = '';
  
  public $state;

  
  public function setCurrentReasons(Reasons $currentReasons)
  {
    $this->currentReasons = $currentReasons;
  }
  
  public function getCurrentReasons()
  {
    return $this->currentReasons;
  }
  
  public function setPreviousReasons(Reasons $previousReasons)
  {
    $this->previousReasons = $previousReasons;
  }
  
  public function getPreviousReasons()
  {
    return $this->previousReasons;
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


class_alias(ProjectState::class, 'Google_Service_Appengine_ProjectState');
