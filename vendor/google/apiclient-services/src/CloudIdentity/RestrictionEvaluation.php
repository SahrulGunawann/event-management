<?php


namespace Google\Service\CloudIdentity;

class RestrictionEvaluation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_EVALUATING = 'EVALUATING';
  
  public const STATE_COMPLIANT = 'COMPLIANT';
  
  public const STATE_FORWARD_COMPLIANT = 'FORWARD_COMPLIANT';
  
  public const STATE_NON_COMPLIANT = 'NON_COMPLIANT';
  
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


class_alias(RestrictionEvaluation::class, 'Google_Service_CloudIdentity_RestrictionEvaluation');
