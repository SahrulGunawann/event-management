<?php


namespace Google\Service;

use Google\Client;


class CloudNaturalLanguage extends \Google\Service
{
  
  const CLOUD_LANGUAGE =
      "https://www.googleapis.com/auth/cloud-language";
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $documents;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://language.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://language.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v2';
    $this->serviceName = 'language';

    $this->documents = new CloudNaturalLanguage\Resource\Documents(
        $this,
        $this->serviceName,
        'documents',
        [
          'methods' => [
            'analyzeEntities' => [
              'path' => 'v2/documents:analyzeEntities',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'analyzeSentiment' => [
              'path' => 'v2/documents:analyzeSentiment',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'annotateText' => [
              'path' => 'v2/documents:annotateText',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'classifyText' => [
              'path' => 'v2/documents:classifyText',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'moderateText' => [
              'path' => 'v2/documents:moderateText',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(CloudNaturalLanguage::class, 'Google_Service_CloudNaturalLanguage');
