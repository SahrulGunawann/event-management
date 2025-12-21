<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\PublicAdvertisedPrefix;
use Google\Service\Compute\PublicAdvertisedPrefixList;


class PublicAdvertisedPrefixes extends \Google\Service\Resource
{
  
  public function announce($project, $publicAdvertisedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'publicAdvertisedPrefix' => $publicAdvertisedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('announce', [$params], Operation::class);
  }
  
  public function delete($project, $publicAdvertisedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'publicAdvertisedPrefix' => $publicAdvertisedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $publicAdvertisedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'publicAdvertisedPrefix' => $publicAdvertisedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PublicAdvertisedPrefix::class);
  }
  
  public function insert($project, PublicAdvertisedPrefix $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listPublicAdvertisedPrefixes($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PublicAdvertisedPrefixList::class);
  }
  
  public function patch($project, $publicAdvertisedPrefix, PublicAdvertisedPrefix $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'publicAdvertisedPrefix' => $publicAdvertisedPrefix, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function withdraw($project, $publicAdvertisedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'publicAdvertisedPrefix' => $publicAdvertisedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('withdraw', [$params], Operation::class);
  }
}


class_alias(PublicAdvertisedPrefixes::class, 'Google_Service_Compute_Resource_PublicAdvertisedPrefixes');
