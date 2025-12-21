<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\ImageFamilyView;


class ImageFamilyViews extends \Google\Service\Resource
{
  
  public function get($project, $zone, $family, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'family' => $family];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ImageFamilyView::class);
  }
}


class_alias(ImageFamilyViews::class, 'Google_Service_Compute_Resource_ImageFamilyViews');
