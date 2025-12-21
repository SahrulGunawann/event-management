<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ValidateEventThreatDetectionCustomModuleRequest;
use Google\Service\SecurityCommandCenter\ValidateEventThreatDetectionCustomModuleResponse;


class OrganizationsEventThreatDetectionSettings extends \Google\Service\Resource
{
  
  public function validateCustomModule($parent, ValidateEventThreatDetectionCustomModuleRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('validateCustomModule', [$params], ValidateEventThreatDetectionCustomModuleResponse::class);
  }
}


class_alias(OrganizationsEventThreatDetectionSettings::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsEventThreatDetectionSettings');
