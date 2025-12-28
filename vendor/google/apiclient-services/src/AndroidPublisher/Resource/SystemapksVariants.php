<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\SystemApksListResponse;
use Google\Service\AndroidPublisher\Variant;


class SystemapksVariants extends \Google\Service\Resource
{
  
  public function create($packageName, $versionCode, Variant $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'versionCode' => $versionCode, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Variant::class);
  }
  
  public function download($packageName, $versionCode, $variantId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'versionCode' => $versionCode, 'variantId' => $variantId];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params]);
  }
  
  public function get($packageName, $versionCode, $variantId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'versionCode' => $versionCode, 'variantId' => $variantId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Variant::class);
  }
  
  public function listSystemapksVariants($packageName, $versionCode, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'versionCode' => $versionCode];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SystemApksListResponse::class);
  }
}


class_alias(SystemapksVariants::class, 'Google_Service_AndroidPublisher_Resource_SystemapksVariants');
