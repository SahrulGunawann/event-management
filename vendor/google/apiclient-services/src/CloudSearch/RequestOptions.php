<?php


namespace Google\Service\CloudSearch;

class RequestOptions extends \Google\Model
{
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';
  
  public $languageCode;
  
  public $searchApplicationId;
  
  public $timeZone;

  
  public function setDebugOptions(DebugOptions $debugOptions)
  {
    $this->debugOptions = $debugOptions;
  }
  
  public function getDebugOptions()
  {
    return $this->debugOptions;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setSearchApplicationId($searchApplicationId)
  {
    $this->searchApplicationId = $searchApplicationId;
  }
  
  public function getSearchApplicationId()
  {
    return $this->searchApplicationId;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(RequestOptions::class, 'Google_Service_CloudSearch_RequestOptions');
