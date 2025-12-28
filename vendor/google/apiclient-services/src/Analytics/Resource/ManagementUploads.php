<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\AnalyticsDataimportDeleteUploadDataRequest;
use Google\Service\Analytics\Upload;
use Google\Service\Analytics\Uploads;


class ManagementUploads extends \Google\Service\Resource
{
  
  public function deleteUploadData($accountId, $webPropertyId, $customDataSourceId, AnalyticsDataimportDeleteUploadDataRequest $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customDataSourceId' => $customDataSourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deleteUploadData', [$params]);
  }
  
  public function get($accountId, $webPropertyId, $customDataSourceId, $uploadId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customDataSourceId' => $customDataSourceId, 'uploadId' => $uploadId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Upload::class);
  }
  
  public function listManagementUploads($accountId, $webPropertyId, $customDataSourceId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customDataSourceId' => $customDataSourceId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Uploads::class);
  }
  
  public function uploadData($accountId, $webPropertyId, $customDataSourceId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customDataSourceId' => $customDataSourceId];
    $params = array_merge($params, $optParams);
    return $this->call('uploadData', [$params], Upload::class);
  }
}


class_alias(ManagementUploads::class, 'Google_Service_Analytics_Resource_ManagementUploads');
