<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\ExpansionFile;
use Google\Service\AndroidPublisher\ExpansionFilesUploadResponse;


class EditsExpansionfiles extends \Google\Service\Resource
{
  
  public function get($packageName, $editId, $apkVersionCode, $expansionFileType, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'apkVersionCode' => $apkVersionCode, 'expansionFileType' => $expansionFileType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ExpansionFile::class);
  }
  
  public function patch($packageName, $editId, $apkVersionCode, $expansionFileType, ExpansionFile $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'apkVersionCode' => $apkVersionCode, 'expansionFileType' => $expansionFileType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ExpansionFile::class);
  }
  
  public function update($packageName, $editId, $apkVersionCode, $expansionFileType, ExpansionFile $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'apkVersionCode' => $apkVersionCode, 'expansionFileType' => $expansionFileType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ExpansionFile::class);
  }
  
  public function upload($packageName, $editId, $apkVersionCode, $expansionFileType, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'apkVersionCode' => $apkVersionCode, 'expansionFileType' => $expansionFileType];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], ExpansionFilesUploadResponse::class);
  }
}


class_alias(EditsExpansionfiles::class, 'Google_Service_AndroidPublisher_Resource_EditsExpansionfiles');
