<?php


namespace Google\Service\CloudIdentity;

class AddIdpCredentialOperationMetadata extends \Google\Model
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


class_alias(AddIdpCredentialOperationMetadata::class, 'Google_Service_CloudIdentity_AddIdpCredentialOperationMetadata');
