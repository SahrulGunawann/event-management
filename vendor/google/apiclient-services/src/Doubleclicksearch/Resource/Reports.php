<?php


namespace Google\Service\Doubleclicksearch\Resource;

use Google\Service\Doubleclicksearch\IdMappingFile;
use Google\Service\Doubleclicksearch\Report;
use Google\Service\Doubleclicksearch\ReportRequest;


class Reports extends \Google\Service\Resource
{
  
  public function generate(ReportRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], Report::class);
  }
  
  public function get($reportId, $optParams = [])
  {
    $params = ['reportId' => $reportId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Report::class);
  }
  
  public function getFile($reportId, $reportFragment, $optParams = [])
  {
    $params = ['reportId' => $reportId, 'reportFragment' => $reportFragment];
    $params = array_merge($params, $optParams);
    return $this->call('getFile', [$params]);
  }
  
  public function getIdMappingFile($agencyId, $advertiserId, $optParams = [])
  {
    $params = ['agencyId' => $agencyId, 'advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('getIdMappingFile', [$params], IdMappingFile::class);
  }
  
  public function request(ReportRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('request', [$params], Report::class);
  }
}


class_alias(Reports::class, 'Google_Service_Doubleclicksearch_Resource_Reports');
