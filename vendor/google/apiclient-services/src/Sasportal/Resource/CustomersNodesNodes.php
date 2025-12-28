<?php


namespace Google\Service\Sasportal\Resource;

use Google\Service\Sasportal\SasPortalListNodesResponse;
use Google\Service\Sasportal\SasPortalNode;


class CustomersNodesNodes extends \Google\Service\Resource
{
  
  public function create($parent, SasPortalNode $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SasPortalNode::class);
  }
  
  public function listCustomersNodesNodes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SasPortalListNodesResponse::class);
  }
}


class_alias(CustomersNodesNodes::class, 'Google_Service_Sasportal_Resource_CustomersNodesNodes');
