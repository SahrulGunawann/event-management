<?php


namespace Google\Service\CloudKMS\Resource;

use Google\Service\CloudKMS\KeyAccessJustificationsPolicyConfig;


class Organizations extends \Google\Service\Resource
{
  
  public function getKajPolicyConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getKajPolicyConfig', [$params], KeyAccessJustificationsPolicyConfig::class);
  }
  
  public function updateKajPolicyConfig($name, KeyAccessJustificationsPolicyConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateKajPolicyConfig', [$params], KeyAccessJustificationsPolicyConfig::class);
  }
}


class_alias(Organizations::class, 'Google_Service_CloudKMS_Resource_Organizations');
