<?php


namespace Google\Service\CloudIdentity;

class UpdateInboundSamlSsoProfileOperationMetadata extends \Google\Model
{
  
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


class_alias(UpdateInboundSamlSsoProfileOperationMetadata::class, 'Google_Service_CloudIdentity_UpdateInboundSamlSsoProfileOperationMetadata');
