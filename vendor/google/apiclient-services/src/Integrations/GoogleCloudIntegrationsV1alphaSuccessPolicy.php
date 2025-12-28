<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSuccessPolicy extends \Google\Model
{
  
  public const FINAL_STATE_FINAL_STATE_UNSPECIFIED = 'FINAL_STATE_UNSPECIFIED';
  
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


class_alias(GoogleCloudIntegrationsV1alphaSuccessPolicy::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSuccessPolicy');
