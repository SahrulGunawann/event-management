<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2CreateInspectTemplateRequest;
use Google\Service\DLP\GooglePrivacyDlpV2InspectTemplate;
use Google\Service\DLP\GooglePrivacyDlpV2ListInspectTemplatesResponse;
use Google\Service\DLP\GooglePrivacyDlpV2UpdateInspectTemplateRequest;
use Google\Service\DLP\GoogleProtobufEmpty;


class OrganizationsLocationsInspectTemplates extends \Google\Service\Resource
{
  
  public function create($parent, GooglePrivacyDlpV2CreateInspectTemplateRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GooglePrivacyDlpV2InspectTemplate::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GooglePrivacyDlpV2InspectTemplate::class);
  }
  
  public function listOrganizationsLocationsInspectTemplates($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListInspectTemplatesResponse::class);
  }
  
  public function patch($name, GooglePrivacyDlpV2UpdateInspectTemplateRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GooglePrivacyDlpV2InspectTemplate::class);
  }
}


class_alias(OrganizationsLocationsInspectTemplates::class, 'Google_Service_DLP_Resource_OrganizationsLocationsInspectTemplates');
