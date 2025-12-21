<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\Columns;


class MetadataColumns extends \Google\Service\Resource
{
  
  public function listMetadataColumns($reportType, $optParams = [])
  {
    $params = ['reportType' => $reportType];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Columns::class);
  }
}


class_alias(MetadataColumns::class, 'Google_Service_Analytics_Resource_MetadataColumns');
