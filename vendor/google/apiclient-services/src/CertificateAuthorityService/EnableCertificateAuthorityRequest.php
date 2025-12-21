<?php


namespace Google\Service\CertificateAuthorityService;

class EnableCertificateAuthorityRequest extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(EnableCertificateAuthorityRequest::class, 'Google_Service_CertificateAuthorityService_EnableCertificateAuthorityRequest');
