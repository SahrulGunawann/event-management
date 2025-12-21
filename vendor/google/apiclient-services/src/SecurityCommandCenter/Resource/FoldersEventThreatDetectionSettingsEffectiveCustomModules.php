<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\EffectiveEventThreatDetectionCustomModule;
use Google\Service\SecurityCommandCenter\ListEffectiveEventThreatDetectionCustomModulesResponse;


class FoldersEventThreatDetectionSettingsEffectiveCustomModules extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], EffectiveEventThreatDetectionCustomModule::class);
  }
  
  public function listFoldersEventThreatDetectionSettingsEffectiveCustomModules($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEffectiveEventThreatDetectionCustomModulesResponse::class);
  }
}


class_alias(FoldersEventThreatDetectionSettingsEffectiveCustomModules::class, 'Google_Service_SecurityCommandCenter_Resource_FoldersEventThreatDetectionSettingsEffectiveCustomModules');
