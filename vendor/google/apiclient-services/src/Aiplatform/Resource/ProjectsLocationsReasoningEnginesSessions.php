<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1AppendEventResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListSessionsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1Session;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1SessionEvent;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsReasoningEnginesSessions extends \Google\Service\Resource
{
  
  public function appendEvent($name, GoogleCloudAiplatformV1SessionEvent $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('appendEvent', [$params], GoogleCloudAiplatformV1AppendEventResponse::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1Session $postBody, $optParams = [])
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1Session::class);
  }
  
  public function listProjectsLocationsReasoningEnginesSessions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListSessionsResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1Session $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1Session::class);
  }
}


class_alias(ProjectsLocationsReasoningEnginesSessions::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsReasoningEnginesSessions');
