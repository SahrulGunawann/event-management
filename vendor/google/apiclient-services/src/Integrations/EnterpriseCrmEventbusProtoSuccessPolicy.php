<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoSuccessPolicy extends \Google\Model
{
  public const FINAL_STATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const FINAL_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const FINAL_STATE_SUSPENDED = 'SUSPENDED';
  
  public $finalState;

  
  public function setFinalState($finalState)
  {
    $this->finalState = $finalState;
  }
  
  public function getFinalState()
  {
    return $this->finalState;
  }
}


class_alias(EnterpriseCrmEventbusProtoSuccessPolicy::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoSuccessPolicy');
