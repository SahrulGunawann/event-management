<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigAccessSettings extends \Google\Collection
{
  protected $collection_key = 'allowlistedDomains';
  
  public $allowPublicAccess;
  
  public $allowlistedDomains;
  
  public $enableWebApp;
  
  public $languageCode;
  
  public $workforceIdentityPoolProvider;

  
  public function setAllowPublicAccess($allowPublicAccess)
  {
    $this->allowPublicAccess = $allowPublicAccess;
  }
  
  public function getAllowPublicAccess()
  {
    return $this->allowPublicAccess;
  }
  
  public function setAllowlistedDomains($allowlistedDomains)
  {
    $this->allowlistedDomains = $allowlistedDomains;
  }
  
  public function getAllowlistedDomains()
  {
    return $this->allowlistedDomains;
  }
  
  public function setEnableWebApp($enableWebApp)
  {
    $this->enableWebApp = $enableWebApp;
  }
  
  public function getEnableWebApp()
  {
    return $this->enableWebApp;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setWorkforceIdentityPoolProvider($workforceIdentityPoolProvider)
  {
    $this->workforceIdentityPoolProvider = $workforceIdentityPoolProvider;
  }
  
  public function getWorkforceIdentityPoolProvider()
  {
    return $this->workforceIdentityPoolProvider;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigAccessSettings::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigAccessSettings');
