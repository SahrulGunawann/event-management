<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SetAddonsRequest extends \Google\Model
{
  protected $addonsConfigType = GoogleCloudApigeeV1AddonsConfig::class;
  protected $addonsConfigDataType = '';

  
  public function setAddonsConfig(GoogleCloudApigeeV1AddonsConfig $addonsConfig)
  {
    $this->addonsConfig = $addonsConfig;
  }
  
  public function getAddonsConfig()
  {
    return $this->addonsConfig;
  }
}


class_alias(GoogleCloudApigeeV1SetAddonsRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SetAddonsRequest');
