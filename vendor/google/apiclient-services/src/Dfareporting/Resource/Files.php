<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DfareportingFile;
use Google\Service\Dfareporting\FileList;


class Files extends \Google\Service\Resource
{
  
  public function get($reportId, $fileId, $optParams = [])
  {
    $params = ['reportId' => $reportId, 'fileId' => $fileId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DfareportingFile::class);
  }
  
  public function listFiles($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FileList::class);
  }
}


class_alias(Files::class, 'Google_Service_Dfareporting_Resource_Files');
