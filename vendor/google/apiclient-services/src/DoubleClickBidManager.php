<?php


namespace Google\Service;

use Google\Client;


class DoubleClickBidManager extends \Google\Service
{
  
  const DOUBLECLICKBIDMANAGER =
      "https://www.googleapis.com/auth/doubleclickbidmanager";

  public $queries;
  public $queries_reports;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://doubleclickbidmanager.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://doubleclickbidmanager.UNIVERSE_DOMAIN/';
    $this->servicePath = 'v2/';
    $this->batchPath = 'batch';
    $this->version = 'v2';
    $this->serviceName = 'doubleclickbidmanager';

    $this->queries = new DoubleClickBidManager\Resource\Queries(
        $this,
        $this->serviceName,
        'queries',
        [
          'methods' => [
            'create' => [
              'path' => 'queries',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'delete' => [
              'path' => 'queries/{queryId}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'queryId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'get' => [
              'path' => 'queries/{queryId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'queryId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'queries',
              'httpMethod' => 'GET',
              'parameters' => [
                'orderBy' => [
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
              ],
            ],'run' => [
              'path' => 'queries/{queryId}:run',
              'httpMethod' => 'POST',
              'parameters' => [
                'queryId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'synchronous' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],
          ]
        ]
    );
    $this->queries_reports = new DoubleClickBidManager\Resource\QueriesReports(
        $this,
        $this->serviceName,
        'reports',
        [
          'methods' => [
            'get' => [
              'path' => 'queries/{queryId}/reports/{reportId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'queryId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'reportId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'queries/{queryId}/reports',
              'httpMethod' => 'GET',
              'parameters' => [
                'queryId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'orderBy' => [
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
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(DoubleClickBidManager::class, 'Google_Service_DoubleClickBidManager');
