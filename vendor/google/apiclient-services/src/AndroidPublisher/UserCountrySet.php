<?php


namespace Google\Service\AndroidPublisher;

class UserCountrySet extends \Google\Collection
{
  protected $collection_key = 'countryCodes';
  
  public $countryCodes;
  
  public $name;

  
  public function setCountryCodes($countryCodes)
  {
    $this->countryCodes = $countryCodes;
  }
  
  public function getCountryCodes()
  {
    return $this->countryCodes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(UserCountrySet::class, 'Google_Service_AndroidPublisher_UserCountrySet');
