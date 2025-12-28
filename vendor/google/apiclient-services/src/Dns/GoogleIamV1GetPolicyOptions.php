<?php


namespace Google\Service\Dns;

class GoogleIamV1GetPolicyOptions extends \Google\Model
{
  
  public $requestedPolicyVersion;

  
  public function setRequestedPolicyVersion($requestedPolicyVersion)
  {
    $this->requestedPolicyVersion = $requestedPolicyVersion;
  }
  
  public function getRequestedPolicyVersion()
  {
    return $this->requestedPolicyVersion;
  }
}


class_alias(GoogleIamV1GetPolicyOptions::class, 'Google_Service_Dns_GoogleIamV1GetPolicyOptions');
