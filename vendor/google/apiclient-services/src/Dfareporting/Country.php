<?php


namespace Google\Service\Dfareporting;

class Country extends \Google\Model
{
  
  public $countryCode;
  
  public $dartId;
  
  public $kind;
  
  public $name;
  
  public $sslEnabled;

  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setDartId($dartId)
  {
    $this->dartId = $dartId;
  }
  
  public function getDartId()
  {
    return $this->dartId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSslEnabled($sslEnabled)
  {
    $this->sslEnabled = $sslEnabled;
  }
  
  public function getSslEnabled()
  {
    return $this->sslEnabled;
  }
}


class_alias(Country::class, 'Google_Service_Dfareporting_Country');
