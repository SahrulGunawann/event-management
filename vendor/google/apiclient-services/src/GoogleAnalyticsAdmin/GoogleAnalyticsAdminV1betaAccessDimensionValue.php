<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessDimensionValue extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccessDimensionValue::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessDimensionValue');
