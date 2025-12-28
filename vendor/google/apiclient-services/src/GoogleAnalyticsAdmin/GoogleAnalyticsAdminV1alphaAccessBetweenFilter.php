<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAccessBetweenFilter extends \Google\Model
{
  protected $fromValueType = GoogleAnalyticsAdminV1alphaNumericValue::class;
  protected $fromValueDataType = '';
  protected $toValueType = GoogleAnalyticsAdminV1alphaNumericValue::class;
  protected $toValueDataType = '';

  
  public function setFromValue(GoogleAnalyticsAdminV1alphaNumericValue $fromValue)
  {
    $this->fromValue = $fromValue;
  }
  
  public function getFromValue()
  {
    return $this->fromValue;
  }
  
  public function setToValue(GoogleAnalyticsAdminV1alphaNumericValue $toValue)
  {
    $this->toValue = $toValue;
  }
  
  public function getToValue()
  {
    return $this->toValue;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAccessBetweenFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAccessBetweenFilter');
