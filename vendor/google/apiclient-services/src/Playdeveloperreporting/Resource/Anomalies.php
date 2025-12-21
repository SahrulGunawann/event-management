<?php


namespace Google\Service\Playdeveloperreporting\Resource;

use Google\Service\Playdeveloperreporting\GooglePlayDeveloperReportingV1beta1ListAnomaliesResponse;


class Anomalies extends \Google\Service\Resource
{
  
  public function listAnomalies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePlayDeveloperReportingV1beta1ListAnomaliesResponse::class);
  }
}


class_alias(Anomalies::class, 'Google_Service_Playdeveloperreporting_Resource_Anomalies');
