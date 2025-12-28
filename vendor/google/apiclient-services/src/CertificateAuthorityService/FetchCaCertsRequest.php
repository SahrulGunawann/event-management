<?php


namespace Google\Service\CertificateAuthorityService;

class FetchCaCertsRequest extends \Google\Model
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


class_alias(FetchCaCertsRequest::class, 'Google_Service_CertificateAuthorityService_FetchCaCertsRequest');
