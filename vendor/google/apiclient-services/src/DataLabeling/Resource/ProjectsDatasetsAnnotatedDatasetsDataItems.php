<?php


namespace Google\Service\DataLabeling\Resource;

use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1DataItem;
use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1ListDataItemsResponse;


class ProjectsDatasetsAnnotatedDatasetsDataItems extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDatalabelingV1beta1DataItem::class);
  }
  
  public function listProjectsDatasetsAnnotatedDatasetsDataItems($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDatalabelingV1beta1ListDataItemsResponse::class);
  }
}


class_alias(ProjectsDatasetsAnnotatedDatasetsDataItems::class, 'Google_Service_DataLabeling_Resource_ProjectsDatasetsAnnotatedDatasetsDataItems');
