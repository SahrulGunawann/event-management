<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\Bundle;
use Google\Service\AndroidPublisher\BundlesListResponse;


class EditsBundles extends \Google\Service\Resource
{
  
  public function listEditsBundles($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BundlesListResponse::class);
  }
  
  public function upload($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], Bundle::class);
  }
}


class_alias(EditsBundles::class, 'Google_Service_AndroidPublisher_Resource_EditsBundles');
