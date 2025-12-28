<?php


namespace Google\Service\CloudIdentity;

class CreateInboundSamlSsoProfileOperationMetadata extends \Google\Model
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


class_alias(CreateInboundSamlSsoProfileOperationMetadata::class, 'Google_Service_CloudIdentity_CreateInboundSamlSsoProfileOperationMetadata');
