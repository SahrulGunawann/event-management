<?php


namespace Google\Service\Vision\Resource;

use Google\Service\Vision\AsyncBatchAnnotateFilesRequest;
use Google\Service\Vision\BatchAnnotateFilesRequest;
use Google\Service\Vision\BatchAnnotateFilesResponse;
use Google\Service\Vision\Operation;


class ProjectsLocationsFiles extends \Google\Service\Resource
{
  
  public function annotate($parent, BatchAnnotateFilesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('annotate', [$params], BatchAnnotateFilesResponse::class);
  }
  
  public function asyncBatchAnnotate($parent, AsyncBatchAnnotateFilesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('asyncBatchAnnotate', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsFiles::class, 'Google_Service_Vision_Resource_ProjectsLocationsFiles');
