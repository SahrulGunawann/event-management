<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaCustomMetric extends \Google\Collection
{
  
  public const MEASUREMENT_UNIT_MEASUREMENT_UNIT_UNSPECIFIED = 'MEASUREMENT_UNIT_UNSPECIFIED';
  
  public const MEASUREMENT_UNIT_STANDARD = 'STANDARD';
  
  public const MEASUREMENT_UNIT_CURRENCY = 'CURRENCY';
  
  public const MEASUREMENT_UNIT_FEET = 'FEET';
  
  public const MEASUREMENT_UNIT_METERS = 'METERS';
  
  public const MEASUREMENT_UNIT_KILOMETERS = 'KILOMETERS';
  
  public const MEASUREMENT_UNIT_MILES = 'MILES';
  
  public const MEASUREMENT_UNIT_MILLISECONDS = 'MILLISECONDS';
  
  public const MEASUREMENT_UNIT_SECONDS = 'SECONDS';
  
  public const MEASUREMENT_UNIT_MINUTES = 'MINUTES';
  
  public const MEASUREMENT_UNIT_HOURS = 'HOURS';
  
  public const SCOPE_METRIC_SCOPE_UNSPECIFIED = 'METRIC_SCOPE_UNSPECIFIED';
  
  public const SCOPE_EVENT = 'EVENT';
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


class_alias(GoogleAnalyticsAdminV1betaCustomMetric::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaCustomMetric');
