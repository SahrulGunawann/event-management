<?php


namespace Google\Service\MyBusinessLodging;

class LanguageSpoken extends \Google\Model
{
  
  public const SPOKEN_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SPOKEN_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SPOKEN_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SPOKEN_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $languageCode;
  
  public $spoken;
  
  public $spokenException;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setSpoken($spoken)
  {
    $this->spoken = $spoken;
  }
  
  public function getSpoken()
  {
    return $this->spoken;
  }
  
  public function setSpokenException($spokenException)
  {
    $this->spokenException = $spokenException;
  }
  
  public function getSpokenException()
  {
    return $this->spokenException;
  }
}


class_alias(LanguageSpoken::class, 'Google_Service_MyBusinessLodging_LanguageSpoken');
