<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1MonetizationConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(GoogleCloudApigeeV1MonetizationConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1MonetizationConfig');
