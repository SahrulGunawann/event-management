<?php


namespace Google\Service\CloudShell;

class StartEnvironmentMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_UNARCHIVING_DISK = 'UNARCHIVING_DISK';
  
  public const STATE_AWAITING_COMPUTE_RESOURCES = 'AWAITING_COMPUTE_RESOURCES';
  
  public const STATE_FINISHED = 'FINISHED';
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(StartEnvironmentMetadata::class, 'Google_Service_CloudShell_StartEnvironmentMetadata');
