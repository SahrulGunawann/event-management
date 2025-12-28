<?php


namespace Google\Service\BigQueryDataPolicyService;

class GetPolicyOptions extends \Google\Model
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


class_alias(GetPolicyOptions::class, 'Google_Service_BigQueryDataPolicyService_GetPolicyOptions');
