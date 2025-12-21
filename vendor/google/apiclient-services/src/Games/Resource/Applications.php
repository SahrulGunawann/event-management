<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\Application;
use Google\Service\Games\ApplicationVerifyResponse;
use Google\Service\Games\EndPoint;


class Applications extends \Google\Service\Resource
{
  
  public function get($applicationId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Application::class);
  }
  
  public function getEndPoint($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getEndPoint', [$params], EndPoint::class);
  }
  
  public function played($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('played', [$params]);
  }
  
  public function verify($applicationId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId];
    $params = array_merge($params, $optParams);
    return $this->call('verify', [$params], ApplicationVerifyResponse::class);
  }
}


class_alias(Applications::class, 'Google_Service_Games_Resource_Applications');
