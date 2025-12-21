<?php


namespace Google\Service;

use Google\Client;


class CustomSearchAPI extends \Google\Service
{


  public $cse;
  public $cse_siterestrict;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://customsearch.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://customsearch.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'customsearch';

    $this->cse = new CustomSearchAPI\Resource\Cse(
        $this,
        $this->serviceName,
        'cse',
        [
          'methods' => [
            'list' => [
              'path' => 'customsearch/v1',
              'httpMethod' => 'GET',
              'parameters' => [
                'c2coff' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'cr' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'cx' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'dateRestrict' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'enableAlternateSearchHandler' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'exactTerms' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'excludeTerms' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'fileType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'filter' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'gl' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'googlehost' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'highRange' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'hl' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'hq' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgColorType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgDominantColor' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgSize' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'linkSite' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'lowRange' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'lr' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'num' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'orTerms' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'q' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'relatedSite' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'rights' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'safe' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'searchType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'siteSearch' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'siteSearchFilter' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'snippetLength' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'sort' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'start' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
              ],
            ],
          ]
        ]
    );
    $this->cse_siterestrict = new CustomSearchAPI\Resource\CseSiterestrict(
        $this,
        $this->serviceName,
        'siterestrict',
        [
          'methods' => [
            'list' => [
              'path' => 'customsearch/v1/siterestrict',
              'httpMethod' => 'GET',
              'parameters' => [
                'c2coff' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'cr' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'cx' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'dateRestrict' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'enableAlternateSearchHandler' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'exactTerms' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'excludeTerms' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'fileType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'filter' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'gl' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'googlehost' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'highRange' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'hl' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'hq' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgColorType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgDominantColor' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgSize' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'imgType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'linkSite' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'lowRange' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'lr' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'num' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'orTerms' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'q' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'relatedSite' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'rights' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'safe' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'searchType' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'siteSearch' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'siteSearchFilter' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'snippetLength' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'sort' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'start' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(CustomSearchAPI::class, 'Google_Service_CustomSearchAPI');
