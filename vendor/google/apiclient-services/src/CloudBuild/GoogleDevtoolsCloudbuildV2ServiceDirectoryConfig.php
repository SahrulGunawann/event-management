<?php


namespace Google\Service\CloudBuild;

class GoogleDevtoolsCloudbuildV2ServiceDirectoryConfig extends \Google\Model
{
  
  public $service;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleDevtoolsCloudbuildV2ServiceDirectoryConfig::class, 'Google_Service_CloudBuild_GoogleDevtoolsCloudbuildV2ServiceDirectoryConfig');
