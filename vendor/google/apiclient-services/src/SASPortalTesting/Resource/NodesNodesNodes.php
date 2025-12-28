<?php


namespace Google\Service\SASPortalTesting\Resource;

use Google\Service\SASPortalTesting\SasPortalListNodesResponse;
use Google\Service\SASPortalTesting\SasPortalNode;


class NodesNodesNodes extends \Google\Service\Resource
{
  
  public function create($parent, SasPortalNode $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SasPortalNode::class);
  }
  
  public function listNodesNodesNodes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SasPortalListNodesResponse::class);
  }
}


class_alias(NodesNodesNodes::class, 'Google_Service_SASPortalTesting_Resource_NodesNodesNodes');
