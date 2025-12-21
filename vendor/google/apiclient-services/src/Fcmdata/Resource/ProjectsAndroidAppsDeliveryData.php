<?php


namespace Google\Service\Fcmdata\Resource;

use Google\Service\Fcmdata\GoogleFirebaseFcmDataV1beta1ListAndroidDeliveryDataResponse;


class ProjectsAndroidAppsDeliveryData extends \Google\Service\Resource
{
  
  public function listProjectsAndroidAppsDeliveryData($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleFirebaseFcmDataV1beta1ListAndroidDeliveryDataResponse::class);
  }
}


class_alias(ProjectsAndroidAppsDeliveryData::class, 'Google_Service_Fcmdata_Resource_ProjectsAndroidAppsDeliveryData');
