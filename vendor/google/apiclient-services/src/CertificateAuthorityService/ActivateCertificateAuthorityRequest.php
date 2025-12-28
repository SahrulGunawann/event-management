<?php


namespace Google\Service\CertificateAuthorityService;

class ActivateCertificateAuthorityRequest extends \Google\Model
{
  
  public $pemCaCertificate;
  
  public $requestId;
  protected $subordinateConfigType = SubordinateConfig::class;
  protected $subordinateConfigDataType = '';

  
  public function setPemCaCertificate($pemCaCertificate)
  {
    $this->pemCaCertificate = $pemCaCertificate;
  }
  
  public function getPemCaCertificate()
  {
    return $this->pemCaCertificate;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setSubordinateConfig(SubordinateConfig $subordinateConfig)
  {
    $this->subordinateConfig = $subordinateConfig;
  }
  
  public function getSubordinateConfig()
  {
    return $this->subordinateConfig;
  }
}


class_alias(ActivateCertificateAuthorityRequest::class, 'Google_Service_CertificateAuthorityService_ActivateCertificateAuthorityRequest');
