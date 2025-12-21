<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaCustomDimension extends \Google\Model
{
  
  public $description;
  
  public $disallowAdsPersonalization;
  
  public $displayName;
  
  public $name;
  
  public $parameterName;
  
  public $scope;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisallowAdsPersonalization($disallowAdsPersonalization)
  {
    $this->disallowAdsPersonalization = $disallowAdsPersonalization;
  }
  
  public function getDisallowAdsPersonalization()
  {
    return $this->disallowAdsPersonalization;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameterName($parameterName)
  {
    $this->parameterName = $parameterName;
  }
  
  public function getParameterName()
  {
    return $this->parameterName;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaCustomDimension::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaCustomDimension');
