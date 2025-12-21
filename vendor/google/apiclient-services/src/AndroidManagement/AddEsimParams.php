<?php


namespace Google\Service\AndroidManagement;

class AddEsimParams extends \Google\Model
{
  
  public const ACTIVATION_STATE_ACTIVATION_STATE_UNSPECIFIED = 'ACTIVATION_STATE_UNSPECIFIED';
  
  public const ACTIVATION_STATE_ACTIVATED = 'ACTIVATED';
  
  public const ACTIVATION_STATE_NOT_ACTIVATED = 'NOT_ACTIVATED';
  
  public $activationCode;
  
  public $activationState;

  
  public function setActivationCode($activationCode)
  {
    $this->activationCode = $activationCode;
  }
  
  public function getActivationCode()
  {
    return $this->activationCode;
  }
  
  public function setActivationState($activationState)
  {
    $this->activationState = $activationState;
  }
  
  public function getActivationState()
  {
    return $this->activationState;
  }
}


class_alias(AddEsimParams::class, 'Google_Service_AndroidManagement_AddEsimParams');
