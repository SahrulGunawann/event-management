<?php


namespace Google\Service;

use Google\Client;


class Docs extends \Google\Service
{
  
  const DOCUMENTS =
      "https://www.googleapis.com/auth/documents";
  
  const DOCUMENTS_READONLY =
      "https://www.googleapis.com/auth/documents.readonly";
  
  const DRIVE =
      "https://www.googleapis.com/auth/drive";
  
  const DRIVE_FILE =
      "https://www.googleapis.com/auth/drive.file";
  
  const DRIVE_READONLY =
      "https://www.googleapis.com/auth/drive.readonly";

  public $documents;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://docs.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://docs.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'docs';

    $this->documents = new Docs\Resource\Documents(
        $this,
        $this->serviceName,
        'documents',
        [
          'methods' => [
            'batchUpdate' => [
              'path' => 'v1/documents/{documentId}:batchUpdate',
              'httpMethod' => 'POST',
              'parameters' => [
                'documentId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'create' => [
              'path' => 'v1/documents',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'get' => [
              'path' => 'v1/documents/{documentId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'documentId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'includeTabsContent' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'suggestionsViewMode' => [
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


class_alias(Docs::class, 'Google_Service_Docs');
