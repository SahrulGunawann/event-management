<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DfareportingFile;
use Google\Service\Dfareporting\FileList;


class ReportsFiles extends \Google\Service\Resource
{
  
  public function get($profileId, $reportId, $fileId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'reportId' => $reportId, 'fileId' => $fileId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DfareportingFile::class);
  }
  
  public function listReportsFiles($profileId, $reportId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'reportId' => $reportId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FileList::class);
  }
}


class_alias(ReportsFiles::class, 'Google_Service_Dfareporting_Resource_ReportsFiles');
