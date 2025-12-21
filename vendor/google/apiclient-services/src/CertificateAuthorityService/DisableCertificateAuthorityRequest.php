<?php


namespace Google\Service\CertificateAuthorityService;

class DisableCertificateAuthorityRequest extends \Google\Model
{
  
  public $ignoreDependentResources;
  
  public $requestId;

  
  public function setIgnoreDependentResources($ignoreDependentResources)
  {
    $this->ignoreDependentResources = $ignoreDependentResources;
  }
  
  public function getIgnoreDependentResources()
  {
    return $this->ignoreDependentResources;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(DisableCertificateAuthorityRequest::class, 'Google_Service_CertificateAuthorityService_DisableCertificateAuthorityRequest');
