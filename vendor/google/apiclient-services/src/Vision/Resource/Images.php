<?php


namespace Google\Service\Vision\Resource;

use Google\Service\Vision\AsyncBatchAnnotateImagesRequest;
use Google\Service\Vision\BatchAnnotateImagesRequest;
use Google\Service\Vision\BatchAnnotateImagesResponse;
use Google\Service\Vision\Operation;


class Images extends \Google\Service\Resource
{
  
  public function annotate(BatchAnnotateImagesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('annotate', [$params], BatchAnnotateImagesResponse::class);
  }
  
  public function asyncBatchAnnotate(AsyncBatchAnnotateImagesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('asyncBatchAnnotate', [$params], Operation::class);
  }
}


class_alias(Images::class, 'Google_Service_Vision_Resource_Images');
