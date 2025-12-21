<?php


namespace Google\Service\ServiceConsumerManagement;

class V1Beta1GenerateServiceIdentityResponse extends \Google\Model
{
  protected $identityType = V1Beta1ServiceIdentity::class;
  protected $identityDataType = '';

  
  public function setIdentity(V1Beta1ServiceIdentity $identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
}


class_alias(V1Beta1GenerateServiceIdentityResponse::class, 'Google_Service_ServiceConsumerManagement_V1Beta1GenerateServiceIdentityResponse');
