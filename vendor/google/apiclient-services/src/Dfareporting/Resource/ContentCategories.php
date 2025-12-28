<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\ContentCategoriesListResponse;
use Google\Service\Dfareporting\ContentCategory;


class ContentCategories extends \Google\Service\Resource
{
  
  public function delete($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ContentCategory::class);
  }
  
  public function insert($profileId, ContentCategory $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ContentCategory::class);
  }
  
  public function listContentCategories($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ContentCategoriesListResponse::class);
  }
  
  public function patch($profileId, $id, ContentCategory $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ContentCategory::class);
  }
  
  public function update($profileId, ContentCategory $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ContentCategory::class);
  }
}


class_alias(ContentCategories::class, 'Google_Service_Dfareporting_Resource_ContentCategories');
