<?php


namespace Google\Service\CloudRetail\Resource;

use Google\Service\CloudRetail\GoogleCloudRetailV2ListGenerativeQuestionConfigsResponse;


class ProjectsLocationsCatalogsGenerativeQuestions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsCatalogsGenerativeQuestions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudRetailV2ListGenerativeQuestionConfigsResponse::class);
  }
}


class_alias(ProjectsLocationsCatalogsGenerativeQuestions::class, 'Google_Service_CloudRetail_Resource_ProjectsLocationsCatalogsGenerativeQuestions');
