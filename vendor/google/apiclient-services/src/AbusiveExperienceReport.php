<?php


namespace Google\Service;

use Google\Client;


class AbusiveExperienceReport extends \Google\Service
{


  public $sites;
  public $violatingSites;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://abusiveexperiencereport.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://abusiveexperiencereport.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'abusiveexperiencereport';

    $this->sites = new AbusiveExperienceReport\Resource\Sites(
        $this,
        $this->serviceName,
        'sites',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/{+name}',
              'httpMethod' => 'GET',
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
    $this->violatingSites = new AbusiveExperienceReport\Resource\ViolatingSites(
        $this,
        $this->serviceName,
        'violatingSites',
        [
          'methods' => [
            'list' => [
              'path' => 'v1/violatingSites',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(AbusiveExperienceReport::class, 'Google_Service_AbusiveExperienceReport');
