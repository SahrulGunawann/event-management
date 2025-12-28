<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiSecurityConfig extends \Google\Model
{
  
  public $enabled;
  
  public $expiresAt;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setExpiresAt($expiresAt)
  {
    $this->expiresAt = $expiresAt;
  }
  
  public function getExpiresAt()
  {
    return $this->expiresAt;
  }
}


class_alias(GoogleCloudApigeeV1ApiSecurityConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiSecurityConfig');
