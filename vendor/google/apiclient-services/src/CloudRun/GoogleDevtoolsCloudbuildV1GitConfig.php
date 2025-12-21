<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1GitConfig extends \Google\Model
{
  protected $httpType = GoogleDevtoolsCloudbuildV1HttpConfig::class;
  protected $httpDataType = '';

  
  public function setHttp(GoogleDevtoolsCloudbuildV1HttpConfig $http)
  {
    $this->http = $http;
  }
  
  public function getHttp()
  {
    return $this->http;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1GitConfig::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1GitConfig');
