<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\Pageviews as PageviewsModel;


class PageViews extends \Google\Service\Resource
{
  
  public function get($blogId, $optParams = [])
  {
    $params = ['blogId' => $blogId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PageviewsModel::class);
  }
}


class_alias(PageViews::class, 'Google_Service_Blogger_Resource_PageViews');
