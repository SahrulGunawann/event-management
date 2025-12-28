<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleCloudDocumentaiV1ReviewDocumentRequest;
use Google\Service\Document\GoogleLongrunningOperation;


class ProjectsLocationsProcessorsHumanReviewConfig extends \Google\Service\Resource
{
  
  public function reviewDocument($humanReviewConfig, GoogleCloudDocumentaiV1ReviewDocumentRequest $postBody, $optParams = [])
  {
    $params = ['humanReviewConfig' => $humanReviewConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reviewDocument', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsProcessorsHumanReviewConfig::class, 'Google_Service_Document_Resource_ProjectsLocationsProcessorsHumanReviewConfig');
