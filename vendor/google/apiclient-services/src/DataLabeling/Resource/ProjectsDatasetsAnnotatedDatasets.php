<?php


namespace Google\Service\DataLabeling\Resource;

use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1AnnotatedDataset;
use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1ListAnnotatedDatasetsResponse;
use Google\Service\DataLabeling\GoogleProtobufEmpty;


class ProjectsDatasetsAnnotatedDatasets extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDatalabelingV1beta1AnnotatedDataset::class);
  }
  
  public function listProjectsDatasetsAnnotatedDatasets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDatalabelingV1beta1ListAnnotatedDatasetsResponse::class);
  }
}


class_alias(ProjectsDatasetsAnnotatedDatasets::class, 'Google_Service_DataLabeling_Resource_ProjectsDatasetsAnnotatedDatasets');
