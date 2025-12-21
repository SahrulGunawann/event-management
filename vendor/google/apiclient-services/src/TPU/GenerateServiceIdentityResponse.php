<?php


namespace Google\Service\TPU;

class GenerateServiceIdentityResponse extends \Google\Model
{
  protected $identityType = ServiceIdentity::class;
  protected $identityDataType = '';

  
  public function setIdentity(ServiceIdentity $identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
}


class_alias(GenerateServiceIdentityResponse::class, 'Google_Service_TPU_GenerateServiceIdentityResponse');
