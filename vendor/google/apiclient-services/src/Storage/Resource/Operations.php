<?php


namespace Google\Service\Storage\Resource;

use Google\Service\Storage\AdvanceRelocateBucketOperationRequest;
use Google\Service\Storage\GoogleLongrunningListOperationsResponse;
use Google\Service\Storage\GoogleLongrunningOperation;


class Operations extends \Google\Service\Resource
{
  
  public function advanceRelocateBucket($bucket, $operationId, AdvanceRelocateBucketOperationRequest $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'operationId' => $operationId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('advanceRelocateBucket', [$params]);
  }
  
  public function cancel($bucket, $operationId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'operationId' => $operationId];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params]);
  }
  
  public function get($bucket, $operationId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'operationId' => $operationId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listOperations($bucket, $optParams = [])
  {
    $params = ['bucket' => $bucket];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(Operations::class, 'Google_Service_Storage_Resource_Operations');
