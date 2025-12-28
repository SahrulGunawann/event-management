<?php


namespace Google\Service\CloudRetail\Resource;

use Google\Service\CloudRetail\GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsRequest;
use Google\Service\CloudRetail\GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsResponse;


class ProjectsLocationsCatalogsGenerativeQuestion extends \Google\Service\Resource
{
  
  public function batchUpdate($parent, GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], GoogleCloudRetailV2BatchUpdateGenerativeQuestionConfigsResponse::class);
  }
}


class_alias(ProjectsLocationsCatalogsGenerativeQuestion::class, 'Google_Service_CloudRetail_Resource_ProjectsLocationsCatalogsGenerativeQuestion');
