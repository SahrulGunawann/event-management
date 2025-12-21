<?php


namespace Google\Service;

use Google\Client;


class Slides extends \Google\Service
{
  
  const DRIVE =
      "https://www.googleapis.com/auth/drive";
  
  const DRIVE_FILE =
      "https://www.googleapis.com/auth/drive.file";
  
  const DRIVE_READONLY =
      "https://www.googleapis.com/auth/drive.readonly";
  
  const PRESENTATIONS =
      "https://www.googleapis.com/auth/presentations";
  
  const PRESENTATIONS_READONLY =
      "https://www.googleapis.com/auth/presentations.readonly";
  
  const SPREADSHEETS =
      "https://www.googleapis.com/auth/spreadsheets";
  
  const SPREADSHEETS_READONLY =
      "https://www.googleapis.com/auth/spreadsheets.readonly";

  public $presentations;
  public $presentations_pages;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://slides.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://slides.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'slides';

    $this->presentations = new Slides\Resource\Presentations(
        $this,
        $this->serviceName,
        'presentations',
        [
          'methods' => [
            'batchUpdate' => [
              'path' => 'v1/presentations/{presentationId}:batchUpdate',
              'httpMethod' => 'POST',
              'parameters' => [
                'presentationId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'create' => [
              'path' => 'v1/presentations',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'get' => [
              'path' => 'v1/presentations/{+presentationId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'presentationId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->presentations_pages = new Slides\Resource\PresentationsPages(
        $this,
        $this->serviceName,
        'pages',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/presentations/{presentationId}/pages/{pageObjectId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'presentationId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'pageObjectId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'getThumbnail' => [
              'path' => 'v1/presentations/{presentationId}/pages/{pageObjectId}/thumbnail',
              'httpMethod' => 'GET',
              'parameters' => [
                'presentationId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'pageObjectId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'thumbnailProperties.mimeType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'thumbnailProperties.thumbnailSize' => [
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


class_alias(Slides::class, 'Google_Service_Slides');
