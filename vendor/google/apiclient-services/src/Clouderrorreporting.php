<?php


namespace Google\Service;

use Google\Client;


class Clouderrorreporting extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $projects;
  public $projects_events;
  public $projects_groupStats;
  public $projects_groups;
  public $projects_locations;
  public $projects_locations_events;
  public $projects_locations_groupStats;
  public $projects_locations_groups;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://clouderrorreporting.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://clouderrorreporting.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1beta1';
    $this->serviceName = 'clouderrorreporting';

    $this->projects = new Clouderrorreporting\Resource\Projects(
        $this,
        $this->serviceName,
        'projects',
        [
          'methods' => [
            'deleteEvents' => [
              'path' => 'v1beta1/{+projectName}/events',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'projectName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_events = new Clouderrorreporting\Resource\ProjectsEvents(
        $this,
        $this->serviceName,
        'events',
        [
          'methods' => [
            'list' => [
              'path' => 'v1beta1/{+projectName}/events',
              'httpMethod' => 'GET',
              'parameters' => [
                'projectName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'groupId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.resourceType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.service' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.version' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'timeRange.period' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'report' => [
              'path' => 'v1beta1/{+projectName}/events:report',
              'httpMethod' => 'POST',
              'parameters' => [
                'projectName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_groupStats = new Clouderrorreporting\Resource\ProjectsGroupStats(
        $this,
        $this->serviceName,
        'groupStats',
        [
          'methods' => [
            'list' => [
              'path' => 'v1beta1/{+projectName}/groupStats',
              'httpMethod' => 'GET',
              'parameters' => [
                'projectName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'alignment' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'alignmentTime' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'groupId' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'order' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.resourceType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.service' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.version' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'timeRange.period' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'timedCountDuration' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_groups = new Clouderrorreporting\Resource\ProjectsGroups(
        $this,
        $this->serviceName,
        'groups',
        [
          'methods' => [
            'get' => [
              'path' => 'v1beta1/{+groupName}',
              'httpMethod' => 'GET',
              'parameters' => [
                'groupName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'update' => [
              'path' => 'v1beta1/{+name}',
              'httpMethod' => 'PUT',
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
    $this->projects_locations = new Clouderrorreporting\Resource\ProjectsLocations(
        $this,
        $this->serviceName,
        'locations',
        [
          'methods' => [
            'deleteEvents' => [
              'path' => 'v1beta1/{+projectName}/events',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'projectName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_locations_events = new Clouderrorreporting\Resource\ProjectsLocationsEvents(
        $this,
        $this->serviceName,
        'events',
        [
          'methods' => [
            'list' => [
              'path' => 'v1beta1/{+projectName}/events',
              'httpMethod' => 'GET',
              'parameters' => [
                'projectName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'groupId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.resourceType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.service' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.version' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'timeRange.period' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_locations_groupStats = new Clouderrorreporting\Resource\ProjectsLocationsGroupStats(
        $this,
        $this->serviceName,
        'groupStats',
        [
          'methods' => [
            'list' => [
              'path' => 'v1beta1/{+projectName}/groupStats',
              'httpMethod' => 'GET',
              'parameters' => [
                'projectName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'alignment' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'alignmentTime' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'groupId' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'order' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.resourceType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.service' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'serviceFilter.version' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'timeRange.period' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'timedCountDuration' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_locations_groups = new Clouderrorreporting\Resource\ProjectsLocationsGroups(
        $this,
        $this->serviceName,
        'groups',
        [
          'methods' => [
            'get' => [
              'path' => 'v1beta1/{+groupName}',
              'httpMethod' => 'GET',
              'parameters' => [
                'groupName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'update' => [
              'path' => 'v1beta1/{+name}',
              'httpMethod' => 'PUT',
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


class_alias(Clouderrorreporting::class, 'Google_Service_Clouderrorreporting');
