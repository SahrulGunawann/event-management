<?php


namespace Google\Service\Firebasestorage\Resource;

use Google\Service\Firebasestorage\AddFirebaseRequest;
use Google\Service\Firebasestorage\Bucket;
use Google\Service\Firebasestorage\FirebasestorageEmpty;
use Google\Service\Firebasestorage\ListBucketsResponse;
use Google\Service\Firebasestorage\RemoveFirebaseRequest;


class ProjectsBuckets extends \Google\Service\Resource
{
  
  public function addFirebase($bucket, AddFirebaseRequest $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addFirebase', [$params], Bucket::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Bucket::class);
  }
  
  public function listProjectsBuckets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBucketsResponse::class);
  }
  
  public function removeFirebase($bucket, RemoveFirebaseRequest $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeFirebase', [$params], FirebasestorageEmpty::class);
  }
}


class_alias(ProjectsBuckets::class, 'Google_Service_Firebasestorage_Resource_ProjectsBuckets');
