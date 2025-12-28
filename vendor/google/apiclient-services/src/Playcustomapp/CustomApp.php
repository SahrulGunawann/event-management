<?php


namespace Google\Service\Playcustomapp;

class CustomApp extends \Google\Collection
{
  protected $collection_key = 'organizations';
  
  public $languageCode;
  protected $organizationsType = Organization::class;
  protected $organizationsDataType = 'array';
  
  public $packageName;
  
  public $title;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setOrganizations($organizations)
  {
    $this->organizations = $organizations;
  }
  
  public function getOrganizations()
  {
    return $this->organizations;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(CustomApp::class, 'Google_Service_Playcustomapp_CustomApp');
