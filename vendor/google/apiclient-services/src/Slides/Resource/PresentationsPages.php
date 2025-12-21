<?php


namespace Google\Service\Slides\Resource;

use Google\Service\Slides\Page;
use Google\Service\Slides\Thumbnail;


class PresentationsPages extends \Google\Service\Resource
{
  
  public function get($presentationId, $pageObjectId, $optParams = [])
  {
    $params = ['presentationId' => $presentationId, 'pageObjectId' => $pageObjectId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Page::class);
  }
  
  public function getThumbnail($presentationId, $pageObjectId, $optParams = [])
  {
    $params = ['presentationId' => $presentationId, 'pageObjectId' => $pageObjectId];
    $params = array_merge($params, $optParams);
    return $this->call('getThumbnail', [$params], Thumbnail::class);
  }
}


class_alias(PresentationsPages::class, 'Google_Service_Slides_Resource_PresentationsPages');
