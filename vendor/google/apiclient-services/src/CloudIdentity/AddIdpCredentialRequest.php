<?php


namespace Google\Service\CloudIdentity;

class AddIdpCredentialRequest extends \Google\Model
{
  
  public $pemData;

  
  public function setPemData($pemData)
  {
    $this->pemData = $pemData;
  }
  
  public function getPemData()
  {
    return $this->pemData;
  }
}


class_alias(AddIdpCredentialRequest::class, 'Google_Service_CloudIdentity_AddIdpCredentialRequest');
