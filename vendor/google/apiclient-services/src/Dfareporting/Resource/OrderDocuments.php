<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\OrderDocument;
use Google\Service\Dfareporting\OrderDocumentsListResponse;


class OrderDocuments extends \Google\Service\Resource
{
  
  public function get($profileId, $projectId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'projectId' => $projectId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OrderDocument::class);
  }
  
  public function listOrderDocuments($profileId, $projectId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OrderDocumentsListResponse::class);
  }
}


class_alias(OrderDocuments::class, 'Google_Service_Dfareporting_Resource_OrderDocuments');
