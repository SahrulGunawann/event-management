<?php


namespace Google\Service\ShoppingContent;

class ProductCertification extends \Google\Model
{
  
  public $certificationAuthority;
  
  public $certificationCode;
  
  public $certificationName;
  
  public $certificationValue;

  
  public function setCertificationAuthority($certificationAuthority)
  {
    $this->certificationAuthority = $certificationAuthority;
  }
  
  public function getCertificationAuthority()
  {
    return $this->certificationAuthority;
  }
  
  public function setCertificationCode($certificationCode)
  {
    $this->certificationCode = $certificationCode;
  }
  
  public function getCertificationCode()
  {
    return $this->certificationCode;
  }
  
  public function setCertificationName($certificationName)
  {
    $this->certificationName = $certificationName;
  }
  
  public function getCertificationName()
  {
    return $this->certificationName;
  }
  
  public function setCertificationValue($certificationValue)
  {
    $this->certificationValue = $certificationValue;
  }
  
  public function getCertificationValue()
  {
    return $this->certificationValue;
  }
}


class_alias(ProductCertification::class, 'Google_Service_ShoppingContent_ProductCertification');
