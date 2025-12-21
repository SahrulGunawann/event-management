<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\TargetingTemplate;
use Google\Service\Dfareporting\TargetingTemplatesListResponse;


class TargetingTemplates extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetingTemplate::class);
  }
  
  public function insert($profileId, TargetingTemplate $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], TargetingTemplate::class);
  }
  
  public function listTargetingTemplates($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetingTemplatesListResponse::class);
  }
  
  public function patch($profileId, $id, TargetingTemplate $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], TargetingTemplate::class);
  }
  
  public function update($profileId, TargetingTemplate $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], TargetingTemplate::class);
  }
}


class_alias(TargetingTemplates::class, 'Google_Service_Dfareporting_Resource_TargetingTemplates');
