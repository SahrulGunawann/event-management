<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaMeasurementProtocolSecret extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  
  public $secretValue;

  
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
  
  public function setSecretValue($secretValue)
  {
    $this->secretValue = $secretValue;
  }
  
  public function getSecretValue()
  {
    return $this->secretValue;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaMeasurementProtocolSecret::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaMeasurementProtocolSecret');
