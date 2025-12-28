<?php


namespace Google\Service;

use Google\Client;


class GoogleMarketingPlatformAdminAPI extends \Google\Service
{
  
  const MARKETINGPLATFORMADMIN_ANALYTICS_READ =
      "https://www.googleapis.com/auth/marketingplatformadmin.analytics.read";
  
  const MARKETINGPLATFORMADMIN_ANALYTICS_UPDATE =
      "https://www.googleapis.com/auth/marketingplatformadmin.analytics.update";

  public $organizations;
  public $organizations_analyticsAccountLinks;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://marketingplatformadmin.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://marketingplatformadmin.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1alpha';
    $this->serviceName = 'marketingplatformadmin';

    $this->organizations = new GoogleMarketingPlatformAdminAPI\Resource\Organizations(
        $this,
        $this->serviceName,
        'organizations',
        [
          'methods' => [
            'findSalesPartnerManagedClients' => [
              'path' => 'v1alpha/{+organization}:findSalesPartnerManagedClients',
              'httpMethod' => 'POST',
              'parameters' => [
                'organization' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'get' => [
              'path' => 'v1alpha/{+name}',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v1alpha/organizations',
              'httpMethod' => 'GET',
              'parameters' => [
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'reportPropertyUsage' => [
              'path' => 'v1alpha/{+organization}:reportPropertyUsage',
              'httpMethod' => 'POST',
              'parameters' => [
                'organization' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->organizations_analyticsAccountLinks = new GoogleMarketingPlatformAdminAPI\Resource\OrganizationsAnalyticsAccountLinks(
        $this,
        $this->serviceName,
        'analyticsAccountLinks',
        [
          'methods' => [
            'create' => [
              'path' => 'v1alpha/{+parent}/analyticsAccountLinks',
              'httpMethod' => 'POST',
              'parameters' => [
                'parent' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'delete' => [
              'path' => 'v1alpha/{+name}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v1alpha/{+parent}/analyticsAccountLinks',
              'httpMethod' => 'GET',
              'parameters' => [
                'parent' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'setPropertyServiceLevel' => [
              'path' => 'v1alpha/{+analyticsAccountLink}:setPropertyServiceLevel',
              'httpMethod' => 'POST',
              'parameters' => [
                'analyticsAccountLink' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(GoogleMarketingPlatformAdminAPI::class, 'Google_Service_GoogleMarketingPlatformAdminAPI');
