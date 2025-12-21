<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\DeobfuscationFilesUploadResponse;


class EditsDeobfuscationfiles extends \Google\Service\Resource
{
  
  public function upload($packageName, $editId, $apkVersionCode, $deobfuscationFileType, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'apkVersionCode' => $apkVersionCode, 'deobfuscationFileType' => $deobfuscationFileType];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], DeobfuscationFilesUploadResponse::class);
  }
}


class_alias(EditsDeobfuscationfiles::class, 'Google_Service_AndroidPublisher_Resource_EditsDeobfuscationfiles');
