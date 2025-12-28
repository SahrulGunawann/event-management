<?php


namespace Google\Service\DataLabeling\Resource;

use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1Evaluation;


class ProjectsDatasetsEvaluations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDatalabelingV1beta1Evaluation::class);
  }
}


class_alias(ProjectsDatasetsEvaluations::class, 'Google_Service_DataLabeling_Resource_ProjectsDatasetsEvaluations');
