<?php


namespace Google\Service\Sheets\Resource;

use Google\Service\Sheets\DeveloperMetadata;
use Google\Service\Sheets\SearchDeveloperMetadataRequest;
use Google\Service\Sheets\SearchDeveloperMetadataResponse;


class SpreadsheetsDeveloperMetadata extends \Google\Service\Resource
{
  
  public function get($spreadsheetId, $metadataId, $optParams = [])
  {
    $params = ['spreadsheetId' => $spreadsheetId, 'metadataId' => $metadataId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DeveloperMetadata::class);
  }
  
  public function search($spreadsheetId, SearchDeveloperMetadataRequest $postBody, $optParams = [])
  {
    $params = ['spreadsheetId' => $spreadsheetId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchDeveloperMetadataResponse::class);
  }
}


class_alias(SpreadsheetsDeveloperMetadata::class, 'Google_Service_Sheets_Resource_SpreadsheetsDeveloperMetadata');
