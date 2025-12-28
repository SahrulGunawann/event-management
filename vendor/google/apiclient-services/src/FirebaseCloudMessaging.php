<?php


namespace Google\Service;

use Google\Client;


class FirebaseCloudMessaging extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";
  
  const FIREBASE_MESSAGING =
      "https://www.googleapis.com/auth/firebase.messaging";

  public $projects_messages;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://fcm.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://fcm.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'fcm';

    $this->projects_messages = new FirebaseCloudMessaging\Resource\ProjectsMessages(
        $this,
        $this->serviceName,
        'messages',
        [
          'methods' => [
            'send' => [
              'path' => 'v1/{+parent}/messages:send',
              'httpMethod' => 'POST',
              'parameters' => [
                'parent' => [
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


class_alias(FirebaseCloudMessaging::class, 'Google_Service_FirebaseCloudMessaging');
