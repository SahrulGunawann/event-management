<?php


namespace Google\Service\CloudRetail\Resource;

use Google\Service\CloudRetail\GoogleCloudRetailV2AddCatalogAttributeRequest;
use Google\Service\CloudRetail\GoogleCloudRetailV2AttributesConfig;
use Google\Service\CloudRetail\GoogleCloudRetailV2RemoveCatalogAttributeRequest;
use Google\Service\CloudRetail\GoogleCloudRetailV2ReplaceCatalogAttributeRequest;


class ProjectsLocationsCatalogsAttributesConfig extends \Google\Service\Resource
{
  
  public function addCatalogAttribute($attributesConfig, GoogleCloudRetailV2AddCatalogAttributeRequest $postBody, $optParams = [])
  {
    $params = ['attributesConfig' => $attributesConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addCatalogAttribute', [$params], GoogleCloudRetailV2AttributesConfig::class);
  }
  
  public function removeCatalogAttribute($attributesConfig, GoogleCloudRetailV2RemoveCatalogAttributeRequest $postBody, $optParams = [])
  {
    $params = ['attributesConfig' => $attributesConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeCatalogAttribute', [$params], GoogleCloudRetailV2AttributesConfig::class);
  }
  
  public function replaceCatalogAttribute($attributesConfig, GoogleCloudRetailV2ReplaceCatalogAttributeRequest $postBody, $optParams = [])
  {
    $params = ['attributesConfig' => $attributesConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('replaceCatalogAttribute', [$params], GoogleCloudRetailV2AttributesConfig::class);
  }
}


class_alias(ProjectsLocationsCatalogsAttributesConfig::class, 'Google_Service_CloudRetail_Resource_ProjectsLocationsCatalogsAttributesConfig');
