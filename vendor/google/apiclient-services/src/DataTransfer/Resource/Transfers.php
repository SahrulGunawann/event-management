<?php


namespace Google\Service\DataTransfer\Resource;

use Google\Service\DataTransfer\DataTransfer;
use Google\Service\DataTransfer\DataTransfersListResponse;


class Transfers extends \Google\Service\Resource
{
  
  public function get($dataTransferId, $optParams = [])
  {
    $params = ['dataTransferId' => $dataTransferId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DataTransfer::class);
  }
  
  public function insert(DataTransfer $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], DataTransfer::class);
  }
  
  public function listTransfers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DataTransfersListResponse::class);
  }
}


class_alias(Transfers::class, 'Google_Service_DataTransfer_Resource_Transfers');
