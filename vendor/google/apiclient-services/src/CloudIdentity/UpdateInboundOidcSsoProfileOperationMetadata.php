<?php


namespace Google\Service\CloudIdentity;

class UpdateInboundOidcSsoProfileOperationMetadata extends \Google\Model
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


class_alias(UpdateInboundOidcSsoProfileOperationMetadata::class, 'Google_Service_CloudIdentity_UpdateInboundOidcSsoProfileOperationMetadata');
