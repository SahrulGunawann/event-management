<?php


namespace Google\Service\Chromewebstore\Resource;

use Google\Service\Chromewebstore\CancelSubmissionRequest;
use Google\Service\Chromewebstore\CancelSubmissionResponse;
use Google\Service\Chromewebstore\FetchItemStatusResponse;
use Google\Service\Chromewebstore\PublishItemRequest;
use Google\Service\Chromewebstore\PublishItemResponse;
use Google\Service\Chromewebstore\SetPublishedDeployPercentageRequest;
use Google\Service\Chromewebstore\SetPublishedDeployPercentageResponse;


class PublishersItems extends \Google\Service\Resource
{
  
  public function cancelSubmission($name, CancelSubmissionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancelSubmission', [$params], CancelSubmissionResponse::class);
  }
  
  public function fetchStatus($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('fetchStatus', [$params], FetchItemStatusResponse::class);
  }
  
  public function publish($name, PublishItemRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params], PublishItemResponse::class);
  }
  
  public function setPublishedDeployPercentage($name, SetPublishedDeployPercentageRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setPublishedDeployPercentage', [$params], SetPublishedDeployPercentageResponse::class);
  }
}


class_alias(PublishersItems::class, 'Google_Service_Chromewebstore_Resource_PublishersItems');
