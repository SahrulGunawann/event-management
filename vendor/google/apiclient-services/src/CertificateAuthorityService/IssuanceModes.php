<?php


namespace Google\Service\CertificateAuthorityService;

class IssuanceModes extends \Google\Model
{
  
  public $allowConfigBasedIssuance;
  
  public $allowCsrBasedIssuance;

  
  public function setAllowConfigBasedIssuance($allowConfigBasedIssuance)
  {
    $this->allowConfigBasedIssuance = $allowConfigBasedIssuance;
  }
  
  public function getAllowConfigBasedIssuance()
  {
    return $this->allowConfigBasedIssuance;
  }
  
  public function setAllowCsrBasedIssuance($allowCsrBasedIssuance)
  {
    $this->allowCsrBasedIssuance = $allowCsrBasedIssuance;
  }
  
  public function getAllowCsrBasedIssuance()
  {
    return $this->allowCsrBasedIssuance;
  }
}


class_alias(IssuanceModes::class, 'Google_Service_CertificateAuthorityService_IssuanceModes');
