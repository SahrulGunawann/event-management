<?php


namespace Google\Service;

use Google\Client;


class StreetViewPublish extends \Google\Service
{
  
  const STREETVIEWPUBLISH =
      "https://www.googleapis.com/auth/streetviewpublish";

  public $photo;
  public $photoSequence;
  public $photoSequences;
  public $photos;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://streetviewpublish.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://streetviewpublish.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'streetviewpublish';

    $this->photo = new StreetViewPublish\Resource\Photo(
        $this,
        $this->serviceName,
        'photo',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/photo',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'delete' => [
              'path' => 'v1/photo/{photoId}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'photoId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'get' => [
              'path' => 'v1/photo/{photoId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'photoId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'languageCode' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'view' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'startUpload' => [
              'path' => 'v1/photo:startUpload',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'update' => [
              'path' => 'v1/photo/{id}',
              'httpMethod' => 'PUT',
              'parameters' => [
                'id' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'updateMask' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->photoSequence = new StreetViewPublish\Resource\PhotoSequence(
        $this,
        $this->serviceName,
        'photoSequence',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/photoSequence',
              'httpMethod' => 'POST',
              'parameters' => [
                'inputType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'delete' => [
              'path' => 'v1/photoSequence/{sequenceId}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'sequenceId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'get' => [
              'path' => 'v1/photoSequence/{sequenceId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'sequenceId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'filter' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'view' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'startUpload' => [
              'path' => 'v1/photoSequence:startUpload',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->photoSequences = new StreetViewPublish\Resource\PhotoSequences(
        $this,
        $this->serviceName,
        'photoSequences',
        [
          'methods' => [
            'list' => [
              'path' => 'v1/photoSequences',
              'httpMethod' => 'GET',
              'parameters' => [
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
    $this->photos = new StreetViewPublish\Resource\Photos(
        $this,
        $this->serviceName,
        'photos',
        [
          'methods' => [
            'batchDelete' => [
              'path' => 'v1/photos:batchDelete',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'batchGet' => [
              'path' => 'v1/photos:batchGet',
              'httpMethod' => 'GET',
              'parameters' => [
                'languageCode' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'photoIds' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'view' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'batchUpdate' => [
              'path' => 'v1/photos:batchUpdate',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'list' => [
              'path' => 'v1/photos',
              'httpMethod' => 'GET',
              'parameters' => [
                'filter' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'languageCode' => [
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
                'view' => [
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


class_alias(StreetViewPublish::class, 'Google_Service_StreetViewPublish');
