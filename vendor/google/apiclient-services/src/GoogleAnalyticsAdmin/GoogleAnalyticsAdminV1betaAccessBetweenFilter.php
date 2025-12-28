<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessBetweenFilter extends \Google\Model
{
  protected $fromValueType = GoogleAnalyticsAdminV1betaNumericValue::class;
  protected $fromValueDataType = '';
  protected $toValueType = GoogleAnalyticsAdminV1betaNumericValue::class;
  protected $toValueDataType = '';

  
  public function setFromValue(GoogleAnalyticsAdminV1betaNumericValue $fromValue)
  {
    $this->fromValue = $fromValue;
  }
  
  public function getFromValue()
  {
    return $this->fromValue;
  }
  
  public function setToValue(GoogleAnalyticsAdminV1betaNumericValue $toValue)
  {
    $this->toValue = $toValue;
  }
  
  public function getToValue()
  {
    return $this->toValue;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccessBetweenFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessBetweenFilter');
