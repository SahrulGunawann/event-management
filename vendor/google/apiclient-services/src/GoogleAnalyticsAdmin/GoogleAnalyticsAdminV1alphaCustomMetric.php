<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaCustomMetric extends \Google\Collection
{
  protected $collection_key = 'restrictedMetricType';
  
  public $description;
  
  public $displayName;
  
  public $measurementUnit;
  
  public $name;
  
  public $parameterName;
  
  public $restrictedMetricType;
  
  public $scope;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMeasurementUnit($measurementUnit)
  {
    $this->measurementUnit = $measurementUnit;
  }
  
  public function getMeasurementUnit()
  {
    return $this->measurementUnit;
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
  
  public function setRestrictedMetricType($restrictedMetricType)
  {
    $this->restrictedMetricType = $restrictedMetricType;
  }
  
  public function getRestrictedMetricType()
  {
    return $this->restrictedMetricType;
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


class_alias(GoogleAnalyticsAdminV1alphaCustomMetric::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaCustomMetric');
