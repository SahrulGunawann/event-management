<?php


namespace Google\Service;

use Google\Client;


class BusinessProfilePerformance extends \Google\Service
{


  public $locations;
  public $locations_searchkeywords_impressions_monthly;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://businessprofileperformance.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://businessprofileperformance.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'businessprofileperformance';

    $this->locations = new BusinessProfilePerformance\Resource\Locations(
        $this,
        $this->serviceName,
        'locations',
        [
          'methods' => [
            'fetchMultiDailyMetricsTimeSeries' => [
              'path' => 'v1/{+location}:fetchMultiDailyMetricsTimeSeries',
              'httpMethod' => 'GET',
              'parameters' => [
                'location' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'dailyMetrics' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'dailyRange.endDate.day' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.endDate.month' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.endDate.year' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.startDate.day' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.startDate.month' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.startDate.year' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
              ],
            ],'getDailyMetricsTimeSeries' => [
              'path' => 'v1/{+name}:getDailyMetricsTimeSeries',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'dailyMetric' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'dailyRange.endDate.day' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.endDate.month' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.endDate.year' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.startDate.day' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.startDate.month' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailyRange.startDate.year' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailySubEntityType.dayOfWeek' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'dailySubEntityType.timeOfDay.hours' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailySubEntityType.timeOfDay.minutes' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailySubEntityType.timeOfDay.nanos' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'dailySubEntityType.timeOfDay.seconds' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
              ],
            ],
          ]
        ]
    );
    $this->locations_searchkeywords_impressions_monthly = new BusinessProfilePerformance\Resource\LocationsSearchkeywordsImpressionsMonthly(
        $this,
        $this->serviceName,
        'monthly',
        [
          'methods' => [
            'list' => [
              'path' => 'v1/{+parent}/searchkeywords/impressions/monthly',
              'httpMethod' => 'GET',
              'parameters' => [
                'parent' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'monthlyRange.endMonth.day' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'monthlyRange.endMonth.month' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'monthlyRange.endMonth.year' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'monthlyRange.startMonth.day' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'monthlyRange.startMonth.month' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'monthlyRange.startMonth.year' => [
                  'location' => 'query',
                  'type' => 'integer',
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
  }
}


class_alias(BusinessProfilePerformance::class, 'Google_Service_BusinessProfilePerformance');
