<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListRagCorporaResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RagCorpus;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsRagCorpora extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1RagCorpus $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1RagCorpus::class);
  }
  
  public function listProjectsLocationsRagCorpora($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListRagCorporaResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1RagCorpus $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsRagCorpora::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsRagCorpora');
