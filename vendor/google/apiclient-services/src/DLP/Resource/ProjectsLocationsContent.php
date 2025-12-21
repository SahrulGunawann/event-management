<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2DeidentifyContentRequest;
use Google\Service\DLP\GooglePrivacyDlpV2DeidentifyContentResponse;
use Google\Service\DLP\GooglePrivacyDlpV2InspectContentRequest;
use Google\Service\DLP\GooglePrivacyDlpV2InspectContentResponse;
use Google\Service\DLP\GooglePrivacyDlpV2ReidentifyContentRequest;
use Google\Service\DLP\GooglePrivacyDlpV2ReidentifyContentResponse;


class ProjectsLocationsContent extends \Google\Service\Resource
{
  
  public function deidentify($parent, GooglePrivacyDlpV2DeidentifyContentRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deidentify', [$params], GooglePrivacyDlpV2DeidentifyContentResponse::class);
  }
  
  public function inspect($parent, GooglePrivacyDlpV2InspectContentRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('inspect', [$params], GooglePrivacyDlpV2InspectContentResponse::class);
  }
  
  public function reidentify($parent, GooglePrivacyDlpV2ReidentifyContentRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reidentify', [$params], GooglePrivacyDlpV2ReidentifyContentResponse::class);
  }
}


class_alias(ProjectsLocationsContent::class, 'Google_Service_DLP_Resource_ProjectsLocationsContent');
