<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AspectTypeAuthorization extends \Google\Model
{
  
  public $alternateUsePermission;

  
  public function setAlternateUsePermission($alternateUsePermission)
  {
    $this->alternateUsePermission = $alternateUsePermission;
  }
  
  public function getAlternateUsePermission()
  {
    return $this->alternateUsePermission;
  }
}


class_alias(GoogleCloudDataplexV1AspectTypeAuthorization::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AspectTypeAuthorization');
