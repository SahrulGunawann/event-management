<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\PreviewFeature;
use Google\Service\Compute\PreviewFeatureList;


class PreviewFeatures extends \Google\Service\Resource
{
  
  public function get($project, $previewFeature, $optParams = [])
  {
    $params = ['project' => $project, 'previewFeature' => $previewFeature];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PreviewFeature::class);
  }
  
  public function listPreviewFeatures($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PreviewFeatureList::class);
  }
  
  public function update($project, $previewFeature, PreviewFeature $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'previewFeature' => $previewFeature, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(PreviewFeatures::class, 'Google_Service_Compute_Resource_PreviewFeatures');
