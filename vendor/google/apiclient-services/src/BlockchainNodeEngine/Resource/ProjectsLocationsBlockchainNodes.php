<?php


namespace Google\Service\BlockchainNodeEngine\Resource;

use Google\Service\BlockchainNodeEngine\BlockchainNode;
use Google\Service\BlockchainNodeEngine\ListBlockchainNodesResponse;
use Google\Service\BlockchainNodeEngine\Operation;


class ProjectsLocationsBlockchainNodes extends \Google\Service\Resource
{
  
  public function create($parent, BlockchainNode $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BlockchainNode::class);
  }
  
  public function listProjectsLocationsBlockchainNodes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBlockchainNodesResponse::class);
  }
  
  public function patch($name, BlockchainNode $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBlockchainNodes::class, 'Google_Service_BlockchainNodeEngine_Resource_ProjectsLocationsBlockchainNodes');
