<?php


namespace Google\Service\FirebaseHosting\Resource;

use Google\Service\FirebaseHosting\CancelOperationRequest;
use Google\Service\FirebaseHosting\FirebasehostingEmpty;


class ProjectsSitesCustomDomainsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], FirebasehostingEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], FirebasehostingEmpty::class);
  }
}


class_alias(ProjectsSitesCustomDomainsOperations::class, 'Google_Service_FirebaseHosting_Resource_ProjectsSitesCustomDomainsOperations');
