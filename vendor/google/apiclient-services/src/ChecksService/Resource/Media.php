<?php


namespace Google\Service\ChecksService\Resource;

use Google\Service\ChecksService\GoogleChecksReportV1alphaAnalyzeUploadRequest;
use Google\Service\ChecksService\Operation;


class Media extends \Google\Service\Resource
{
  
  public function upload($parent, GoogleChecksReportV1alphaAnalyzeUploadRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], Operation::class);
  }
}


class_alias(Media::class, 'Google_Service_ChecksService_Resource_Media');
