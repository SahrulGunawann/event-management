<?php


namespace Google\Service\CertificateAuthorityService;

class UndeleteCertificateAuthorityRequest extends \Google\Model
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


class_alias(UndeleteCertificateAuthorityRequest::class, 'Google_Service_CertificateAuthorityService_UndeleteCertificateAuthorityRequest');
