<?php


namespace Google\Service\AndroidPublisher;

class AppDetails extends \Google\Model
{
  
  public $contactEmail;
  
  public $contactPhone;
  
  public $contactWebsite;
  
  public $defaultLanguage;

  
  public function setContactEmail($contactEmail)
  {
    $this->contactEmail = $contactEmail;
  }
  
  public function getContactEmail()
  {
    return $this->contactEmail;
  }
  
  public function setContactPhone($contactPhone)
  {
    $this->contactPhone = $contactPhone;
  }
  
  public function getContactPhone()
  {
    return $this->contactPhone;
  }
  
  public function setContactWebsite($contactWebsite)
  {
    $this->contactWebsite = $contactWebsite;
  }
  
  public function getContactWebsite()
  {
    return $this->contactWebsite;
  }
  
  public function setDefaultLanguage($defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
  }
}


class_alias(AppDetails::class, 'Google_Service_AndroidPublisher_AppDetails');
