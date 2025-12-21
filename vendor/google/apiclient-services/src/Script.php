<?php


namespace Google\Service;

use Google\Client;


class Script extends \Google\Service
{
  
  const MAIL_GOOGLE_COM =
      "https://mail.google.com/";
  
  const WWW_GOOGLE_COM_CALENDAR_FEEDS =
      "https://www.google.com/calendar/feeds";
  
  const WWW_GOOGLE_COM_M8_FEEDS =
      "https://www.google.com/m8/feeds";
  
  const ADMIN_DIRECTORY_GROUP =
      "https://www.googleapis.com/auth/admin.directory.group";
  
  const ADMIN_DIRECTORY_USER =
      "https://www.googleapis.com/auth/admin.directory.user";
  
  const DOCUMENTS =
      "https://www.googleapis.com/auth/documents";
  
  const DRIVE =
      "https://www.googleapis.com/auth/drive";
  
  const FORMS =
      "https://www.googleapis.com/auth/forms";
  
  const FORMS_CURRENTONLY =
      "https://www.googleapis.com/auth/forms.currentonly";
  
  const GROUPS =
      "https://www.googleapis.com/auth/groups";
  
  const SCRIPT_DEPLOYMENTS =
      "https://www.googleapis.com/auth/script.deployments";
  
  const SCRIPT_DEPLOYMENTS_READONLY =
      "https://www.googleapis.com/auth/script.deployments.readonly";
  
  const SCRIPT_METRICS =
      "https://www.googleapis.com/auth/script.metrics";
  
  const SCRIPT_PROCESSES =
      "https://www.googleapis.com/auth/script.processes";
  
  const SCRIPT_PROJECTS =
      "https://www.googleapis.com/auth/script.projects";
  
  const SCRIPT_PROJECTS_READONLY =
      "https://www.googleapis.com/auth/script.projects.readonly";
  
  const SPREADSHEETS =
      "https://www.googleapis.com/auth/spreadsheets";
  
  const USERINFO_EMAIL =
      "https://www.googleapis.com/auth/userinfo.email";

  public $processes;
  public $projects;
  public $projects_deployments;
  public $projects_versions;
  public $scripts;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://script.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://script.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'script';

    $this->processes = new Script\Resource\Processes(
        $this,
        $this->serviceName,
        'processes',
        [
          'methods' => [
            'list' => [
              'path' => 'v1/processes',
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
                'userProcessFilter.deploymentId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'userProcessFilter.endTime' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'userProcessFilter.functionName' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'userProcessFilter.projectName' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'userProcessFilter.scriptId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'userProcessFilter.startTime' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'userProcessFilter.statuses' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'userProcessFilter.types' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'userProcessFilter.userAccessLevels' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'listScriptProcesses' => [
              'path' => 'v1/processes:listScriptProcesses',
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
                'scriptId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'scriptProcessFilter.deploymentId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'scriptProcessFilter.endTime' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'scriptProcessFilter.functionName' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'scriptProcessFilter.startTime' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'scriptProcessFilter.statuses' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'scriptProcessFilter.types' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'scriptProcessFilter.userAccessLevels' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects = new Script\Resource\Projects(
        $this,
        $this->serviceName,
        'projects',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/projects',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'get' => [
              'path' => 'v1/projects/{scriptId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'getContent' => [
              'path' => 'v1/projects/{scriptId}/content',
              'httpMethod' => 'GET',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'versionNumber' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
              ],
            ],'getMetrics' => [
              'path' => 'v1/projects/{scriptId}/metrics',
              'httpMethod' => 'GET',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'metricsFilter.deploymentId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'metricsGranularity' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'updateContent' => [
              'path' => 'v1/projects/{scriptId}/content',
              'httpMethod' => 'PUT',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_deployments = new Script\Resource\ProjectsDeployments(
        $this,
        $this->serviceName,
        'deployments',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/projects/{scriptId}/deployments',
              'httpMethod' => 'POST',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'delete' => [
              'path' => 'v1/projects/{scriptId}/deployments/{deploymentId}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'deploymentId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'get' => [
              'path' => 'v1/projects/{scriptId}/deployments/{deploymentId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'deploymentId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v1/projects/{scriptId}/deployments',
              'httpMethod' => 'GET',
              'parameters' => [
                'scriptId' => [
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
            ],'update' => [
              'path' => 'v1/projects/{scriptId}/deployments/{deploymentId}',
              'httpMethod' => 'PUT',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'deploymentId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->projects_versions = new Script\Resource\ProjectsVersions(
        $this,
        $this->serviceName,
        'versions',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/projects/{scriptId}/versions',
              'httpMethod' => 'POST',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'get' => [
              'path' => 'v1/projects/{scriptId}/versions/{versionNumber}',
              'httpMethod' => 'GET',
              'parameters' => [
                'scriptId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'versionNumber' => [
                  'location' => 'path',
                  'type' => 'integer',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v1/projects/{scriptId}/versions',
              'httpMethod' => 'GET',
              'parameters' => [
                'scriptId' => [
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
    $this->scripts = new Script\Resource\Scripts(
        $this,
        $this->serviceName,
        'scripts',
        [
          'methods' => [
            'run' => [
              'path' => 'v1/scripts/{scriptId}:run',
              'httpMethod' => 'POST',
              'parameters' => [
                'scriptId' => [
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


class_alias(Script::class, 'Google_Service_Script');
