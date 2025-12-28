<?php


namespace Google\Service\CloudIdentity;

class CreateInboundOidcSsoProfileOperationMetadata extends \Google\Model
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


class_alias(CreateInboundOidcSsoProfileOperationMetadata::class, 'Google_Service_CloudIdentity_CreateInboundOidcSsoProfileOperationMetadata');
