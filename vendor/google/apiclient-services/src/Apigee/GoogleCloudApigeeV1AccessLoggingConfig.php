<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AccessLoggingConfig extends \Google\Model
{
  
  public $enabled;
  
  public $filter;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(GoogleCloudApigeeV1AccessLoggingConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AccessLoggingConfig');
