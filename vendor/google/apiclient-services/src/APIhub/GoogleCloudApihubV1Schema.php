<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Schema extends \Google\Model
{
  
  public $displayName;
  
  public $rawValue;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setRawValue($rawValue)
  {
    $this->rawValue = $rawValue;
  }
  
  public function getRawValue()
  {
    return $this->rawValue;
  }
}


class_alias(GoogleCloudApihubV1Schema::class, 'Google_Service_APIhub_GoogleCloudApihubV1Schema');
