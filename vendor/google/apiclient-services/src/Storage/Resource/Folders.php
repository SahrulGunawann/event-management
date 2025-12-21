<?php


namespace Google\Service\Storage\Resource;

use Google\Service\Storage\Folder;
use Google\Service\Storage\Folders as FoldersModel;
use Google\Service\Storage\GoogleLongrunningOperation;


class Folders extends \Google\Service\Resource
{
  
  public function delete($bucket, $folder, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'folder' => $folder];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($bucket, $folder, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'folder' => $folder];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Folder::class);
  }
  
  public function insert($bucket, Folder $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Folder::class);
  }
  
  public function listFolders($bucket, $optParams = [])
  {
    $params = ['bucket' => $bucket];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FoldersModel::class);
  }
  
  public function rename($bucket, $sourceFolder, $destinationFolder, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'sourceFolder' => $sourceFolder, 'destinationFolder' => $destinationFolder];
    $params = array_merge($params, $optParams);
    return $this->call('rename', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Folders::class, 'Google_Service_Storage_Resource_Folders');
