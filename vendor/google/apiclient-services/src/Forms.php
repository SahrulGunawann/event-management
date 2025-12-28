<?php


namespace Google\Service;

use Google\Client;


class Forms extends \Google\Service
{
  
  const DRIVE =
      "https://www.googleapis.com/auth/drive";
  
  const DRIVE_FILE =
      "https://www.googleapis.com/auth/drive.file";
  
  const DRIVE_READONLY =
      "https://www.googleapis.com/auth/drive.readonly";
  
  const FORMS_BODY =
      "https://www.googleapis.com/auth/forms.body";
  
  const FORMS_BODY_READONLY =
      "https://www.googleapis.com/auth/forms.body.readonly";
  
  const FORMS_RESPONSES_READONLY =
      "https://www.googleapis.com/auth/forms.responses.readonly";

  public $forms;
  public $forms_responses;
  public $forms_watches;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://forms.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://forms.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'forms';

    $this->forms = new Forms\Resource\Forms(
        $this,
        $this->serviceName,
        'forms',
        [
          'methods' => [
            'batchUpdate' => [
              'path' => 'v1/forms/{formId}:batchUpdate',
              'httpMethod' => 'POST',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'create' => [
              'path' => 'v1/forms',
              'httpMethod' => 'POST',
              'parameters' => [
                'unpublished' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],'get' => [
              'path' => 'v1/forms/{formId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'setPublishSettings' => [
              'path' => 'v1/forms/{formId}:setPublishSettings',
              'httpMethod' => 'POST',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->forms_responses = new Forms\Resource\FormsResponses(
        $this,
        $this->serviceName,
        'responses',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/forms/{formId}/responses/{responseId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'responseId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v1/forms/{formId}/responses',
              'httpMethod' => 'GET',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'filter' => [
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
    $this->forms_watches = new Forms\Resource\FormsWatches(
        $this,
        $this->serviceName,
        'watches',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/forms/{formId}/watches',
              'httpMethod' => 'POST',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'delete' => [
              'path' => 'v1/forms/{formId}/watches/{watchId}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'watchId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v1/forms/{formId}/watches',
              'httpMethod' => 'GET',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'renew' => [
              'path' => 'v1/forms/{formId}/watches/{watchId}:renew',
              'httpMethod' => 'POST',
              'parameters' => [
                'formId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'watchId' => [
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


class_alias(Forms::class, 'Google_Service_Forms');
