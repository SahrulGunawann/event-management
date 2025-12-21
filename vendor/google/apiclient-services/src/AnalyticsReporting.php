<?php


namespace Google\Service;

use Google\Client;


class AnalyticsReporting extends \Google\Service
{
  
  const ANALYTICS =
      "https://www.googleapis.com/auth/analytics";
  
  const ANALYTICS_READONLY =
      "https://www.googleapis.com/auth/analytics.readonly";

  public $reports;
  public $userActivity;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://analyticsreporting.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://analyticsreporting.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v4';
    $this->serviceName = 'analyticsreporting';

    $this->reports = new AnalyticsReporting\Resource\Reports(
        $this,
        $this->serviceName,
        'reports',
        [
          'methods' => [
            'batchGet' => [
              'path' => 'v4/reports:batchGet',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->userActivity = new AnalyticsReporting\Resource\UserActivity(
        $this,
        $this->serviceName,
        'userActivity',
        [
          'methods' => [
            'search' => [
              'path' => 'v4/userActivity:search',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(AnalyticsReporting::class, 'Google_Service_AnalyticsReporting');
