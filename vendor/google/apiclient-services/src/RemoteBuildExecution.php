<?php


namespace Google\Service;

use Google\Client;


class RemoteBuildExecution extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $actionResults;
  public $actions;
  public $blobs;
  public $operations;
  public $v2;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://remotebuildexecution.googleapis.com/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v2';
    $this->serviceName = 'remotebuildexecution';

    $this->actionResults = new RemoteBuildExecution\Resource\ActionResults(
        $this,
        $this->serviceName,
        'actionResults',
        [
          'methods' => [
            'get' => [
              'path' => 'v2/{+instanceName}/actionResults/{hash}/{sizeBytes}',
              'httpMethod' => 'GET',
              'parameters' => [
                'instanceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'hash' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'sizeBytes' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'inlineOutputFiles' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'inlineStderr' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'inlineStdout' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],'update' => [
              'path' => 'v2/{+instanceName}/actionResults/{hash}/{sizeBytes}',
              'httpMethod' => 'PUT',
              'parameters' => [
                'instanceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'hash' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'sizeBytes' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'resultsCachePolicy.priority' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
              ],
            ],
          ]
        ]
    );
    $this->actions = new RemoteBuildExecution\Resource\Actions(
        $this,
        $this->serviceName,
        'actions',
        [
          'methods' => [
            'execute' => [
              'path' => 'v2/{+instanceName}/actions:execute',
              'httpMethod' => 'POST',
              'parameters' => [
                'instanceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->blobs = new RemoteBuildExecution\Resource\Blobs(
        $this,
        $this->serviceName,
        'blobs',
        [
          'methods' => [
            'batchRead' => [
              'path' => 'v2/{+instanceName}/blobs:batchRead',
              'httpMethod' => 'POST',
              'parameters' => [
                'instanceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'batchUpdate' => [
              'path' => 'v2/{+instanceName}/blobs:batchUpdate',
              'httpMethod' => 'POST',
              'parameters' => [
                'instanceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'findMissing' => [
              'path' => 'v2/{+instanceName}/blobs:findMissing',
              'httpMethod' => 'POST',
              'parameters' => [
                'instanceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'getTree' => [
              'path' => 'v2/{+instanceName}/blobs/{hash}/{sizeBytes}:getTree',
              'httpMethod' => 'GET',
              'parameters' => [
                'instanceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'hash' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'sizeBytes' => [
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
            ],
          ]
        ]
    );
    $this->operations = new RemoteBuildExecution\Resource\Operations(
        $this,
        $this->serviceName,
        'operations',
        [
          'methods' => [
            'waitExecution' => [
              'path' => 'v2/{+name}:waitExecution',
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
    $this->v2 = new RemoteBuildExecution\Resource\V2(
        $this,
        $this->serviceName,
        'v2',
        [
          'methods' => [
            'getCapabilities' => [
              'path' => 'v2/{+instanceName}/capabilities',
              'httpMethod' => 'GET',
              'parameters' => [
                'instanceName' => [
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


class_alias(RemoteBuildExecution::class, 'Google_Service_RemoteBuildExecution');
