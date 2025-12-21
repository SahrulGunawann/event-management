<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\GeneratedApksListResponse;


class Generatedapks extends \Google\Service\Resource
{
  
  public function download($packageName, $versionCode, $downloadId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'versionCode' => $versionCode, 'downloadId' => $downloadId];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params]);
  }
  
  public function listGeneratedapks($packageName, $versionCode, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'versionCode' => $versionCode];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GeneratedApksListResponse::class);
  }
}


class_alias(Generatedapks::class, 'Google_Service_AndroidPublisher_Resource_Generatedapks');
