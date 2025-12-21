<?php


namespace Google\Service;

use Google\Client;


class IAMCredentials extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $locations_workforcePools;
  public $projects_locations_workloadIdentityPools;
  public $projects_serviceAccounts;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://iamcredentials.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://iamcredentials.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'iamcredentials';

    $this->locations_workforcePools = new IAMCredentials\Resource\LocationsWorkforcePools(
        $this,
        $this->serviceName,
        'workforcePools',
        [
          'methods' => [
            'getAllowedLocations' => [
              'path' => 'v1/{+name}/allowedLocations',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_locations_workloadIdentityPools = new IAMCredentials\Resource\ProjectsLocationsWorkloadIdentityPools(
        $this,
        $this->serviceName,
        'workloadIdentityPools',
        [
          'methods' => [
            'getAllowedLocations' => [
              'path' => 'v1/{+name}/allowedLocations',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_serviceAccounts = new IAMCredentials\Resource\ProjectsServiceAccounts(
        $this,
        $this->serviceName,
        'serviceAccounts',
        [
          'methods' => [
            'generateAccessToken' => [
              'path' => 'v1/{+name}:generateAccessToken',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'generateIdToken' => [
              'path' => 'v1/{+name}:generateIdToken',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'getAllowedLocations' => [
              'path' => 'v1/{+name}/allowedLocations',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'signBlob' => [
              'path' => 'v1/{+name}:signBlob',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'signJwt' => [
              'path' => 'v1/{+name}:signJwt',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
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


class_alias(IAMCredentials::class, 'Google_Service_IAMCredentials');
