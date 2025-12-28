<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Firewall;
use Google\Service\Compute\FirewallList;
use Google\Service\Compute\Operation;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class Firewalls extends \Google\Service\Resource
{
  
  public function delete($project, $firewall, $optParams = [])
  {
    $params = ['project' => $project, 'firewall' => $firewall];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $firewall, $optParams = [])
  {
    $params = ['project' => $project, 'firewall' => $firewall];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Firewall::class);
  }
  
  public function insert($project, Firewall $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listFirewalls($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FirewallList::class);
  }
  
  public function patch($project, $firewall, Firewall $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'firewall' => $firewall, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
  
  public function update($project, $firewall, Firewall $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'firewall' => $firewall, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(Firewalls::class, 'Google_Service_Compute_Resource_Firewalls');
