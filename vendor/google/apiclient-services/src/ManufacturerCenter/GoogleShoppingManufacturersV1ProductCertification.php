<?php


namespace Google\Service\ManufacturerCenter;

class GoogleShoppingManufacturersV1ProductCertification extends \Google\Model
{
  
  public $authority;
  
  public $code;
  
  public $link;
  
  public $logo;
  
  public $name;
  
  public $validUntil;
  
  public $value;

  
  public function setAuthority($authority)
  {
    $this->authority = $authority;
  }
  
  public function getAuthority()
  {
    return $this->authority;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setLogo($logo)
  {
    $this->logo = $logo;
  }
  
  public function getLogo()
  {
    return $this->logo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValidUntil($validUntil)
  {
    $this->validUntil = $validUntil;
  }
  
  public function getValidUntil()
  {
    return $this->validUntil;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleShoppingManufacturersV1ProductCertification::class, 'Google_Service_ManufacturerCenter_GoogleShoppingManufacturersV1ProductCertification');
