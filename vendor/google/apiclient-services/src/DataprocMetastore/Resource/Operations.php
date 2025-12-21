<?php


namespace Google\Service\DataprocMetastore\Resource;

use Google\Service\DataprocMetastore\CancelOperationRequest;
use Google\Service\DataprocMetastore\MetastoreEmpty;


class Operations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], MetastoreEmpty::class);
  }
}


class_alias(Operations::class, 'Google_Service_DataprocMetastore_Resource_Operations');
