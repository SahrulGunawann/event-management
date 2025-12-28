<?php


namespace Google\Service\Keep\Resource;

use Google\Service\Keep\BatchCreatePermissionsRequest;
use Google\Service\Keep\BatchCreatePermissionsResponse;
use Google\Service\Keep\BatchDeletePermissionsRequest;
use Google\Service\Keep\KeepEmpty;


class NotesPermissions extends \Google\Service\Resource
{
  
  public function batchCreate($parent, BatchCreatePermissionsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCreate', [$params], BatchCreatePermissionsResponse::class);
  }
  
  public function batchDelete($parent, BatchDeletePermissionsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params], KeepEmpty::class);
  }
}


class_alias(NotesPermissions::class, 'Google_Service_Keep_Resource_NotesPermissions');
