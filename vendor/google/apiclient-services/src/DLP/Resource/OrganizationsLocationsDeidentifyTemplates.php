<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2CreateDeidentifyTemplateRequest;
use Google\Service\DLP\GooglePrivacyDlpV2DeidentifyTemplate;
use Google\Service\DLP\GooglePrivacyDlpV2ListDeidentifyTemplatesResponse;
use Google\Service\DLP\GooglePrivacyDlpV2UpdateDeidentifyTemplateRequest;
use Google\Service\DLP\GoogleProtobufEmpty;


class OrganizationsLocationsDeidentifyTemplates extends \Google\Service\Resource
{
  
  public function create($parent, GooglePrivacyDlpV2CreateDeidentifyTemplateRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GooglePrivacyDlpV2DeidentifyTemplate::class);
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
    return $this->call('get', [$params], GooglePrivacyDlpV2DeidentifyTemplate::class);
  }
  
  public function listOrganizationsLocationsDeidentifyTemplates($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListDeidentifyTemplatesResponse::class);
  }
  
  public function patch($name, GooglePrivacyDlpV2UpdateDeidentifyTemplateRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GooglePrivacyDlpV2DeidentifyTemplate::class);
  }
}


class_alias(OrganizationsLocationsDeidentifyTemplates::class, 'Google_Service_DLP_Resource_OrganizationsLocationsDeidentifyTemplates');
