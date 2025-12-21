<?php


namespace Google\Service\AndroidPublisher;

class UserCountriesTargeting extends \Google\Collection
{
  protected $collection_key = 'countryCodes';
  
  public $countryCodes;
  
  public $exclude;

  
  public function setCountryCodes($countryCodes)
  {
    $this->countryCodes = $countryCodes;
  }
  
  public function getCountryCodes()
  {
    return $this->countryCodes;
  }
  
  public function setExclude($exclude)
  {
    $this->exclude = $exclude;
  }
  
  public function getExclude()
  {
    return $this->exclude;
  }
}


class_alias(UserCountriesTargeting::class, 'Google_Service_AndroidPublisher_UserCountriesTargeting');
