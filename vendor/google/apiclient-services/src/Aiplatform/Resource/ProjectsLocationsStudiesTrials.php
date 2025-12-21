<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1AddTrialMeasurementRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1CompleteTrialRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListOptimalTrialsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListOptimalTrialsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListTrialsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1StopTrialRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1SuggestTrialsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1Trial;
use Google\Service\Aiplatform\GoogleLongrunningOperation;
use Google\Service\Aiplatform\GoogleProtobufEmpty;


class ProjectsLocationsStudiesTrials extends \Google\Service\Resource
{
  
  public function addTrialMeasurement($trialName, GoogleCloudAiplatformV1AddTrialMeasurementRequest $postBody, $optParams = [])
  {
    $params = ['trialName' => $trialName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addTrialMeasurement', [$params], GoogleCloudAiplatformV1Trial::class);
  }
  
  public function checkTrialEarlyStoppingState($trialName, GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateRequest $postBody, $optParams = [])
  {
    $params = ['trialName' => $trialName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('checkTrialEarlyStoppingState', [$params], GoogleLongrunningOperation::class);
  }
  
  public function complete($name, GoogleCloudAiplatformV1CompleteTrialRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('complete', [$params], GoogleCloudAiplatformV1Trial::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1Trial $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1Trial::class);
  }
  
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1Trial::class);
  }
  
  public function listProjectsLocationsStudiesTrials($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListTrialsResponse::class);
  }
  
  public function listOptimalTrials($parent, GoogleCloudAiplatformV1ListOptimalTrialsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('listOptimalTrials', [$params], GoogleCloudAiplatformV1ListOptimalTrialsResponse::class);
  }
  
  public function stop($name, GoogleCloudAiplatformV1StopTrialRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('stop', [$params], GoogleCloudAiplatformV1Trial::class);
  }
  
  public function suggest($parent, GoogleCloudAiplatformV1SuggestTrialsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('suggest', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsStudiesTrials::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsStudiesTrials');
