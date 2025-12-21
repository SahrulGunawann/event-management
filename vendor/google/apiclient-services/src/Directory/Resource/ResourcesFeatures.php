<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Feature;
use Google\Service\Directory\FeatureRename;
use Google\Service\Directory\Features;


class ResourcesFeatures extends \Google\Service\Resource
{
  
  public function delete($customer, $featureKey, $optParams = [])
  {
    $params = ['customer' => $customer, 'featureKey' => $featureKey];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customer, $featureKey, $optParams = [])
  {
    $params = ['customer' => $customer, 'featureKey' => $featureKey];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Feature::class);
  }
  
  public function insert($customer, Feature $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Feature::class);
  }
  
  public function listResourcesFeatures($customer, $optParams = [])
  {
    $params = ['customer' => $customer];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Features::class);
  }
  
  public function patch($customer, $featureKey, Feature $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'featureKey' => $featureKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Feature::class);
  }
  
  public function rename($customer, $oldName, FeatureRename $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'oldName' => $oldName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('rename', [$params]);
  }
  
  public function update($customer, $featureKey, Feature $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'featureKey' => $featureKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Feature::class);
  }
}


class_alias(ResourcesFeatures::class, 'Google_Service_Directory_Resource_ResourcesFeatures');
