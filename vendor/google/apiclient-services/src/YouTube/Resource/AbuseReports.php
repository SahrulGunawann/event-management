<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\AbuseReport;


class AbuseReports extends \Google\Service\Resource
{
  
  public function insert($part, AbuseReport $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AbuseReport::class);
  }
}


class_alias(AbuseReports::class, 'Google_Service_YouTube_Resource_AbuseReports');
