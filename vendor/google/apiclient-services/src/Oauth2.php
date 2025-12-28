<?php


namespace Google\Service;

use Google\Client;
use Google\Service\Oauth2\Tokeninfo;


class Oauth2 extends \Google\Service
{
  
  const USERINFO_EMAIL =
      "https://www.googleapis.com/auth/userinfo.email";
  
  const USERINFO_PROFILE =
      "https://www.googleapis.com/auth/userinfo.profile";
  
  const OPENID =
      "openid";

  public $userinfo;
  public $userinfo_v2_me;
  public $rootUrlTemplate;
  private $base_methods;
  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://www.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://www.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch/oauth2/v2';
    $this->version = 'v2';
    $this->serviceName = 'oauth2';

    $this->userinfo = new Oauth2\Resource\Userinfo(
        $this,
        $this->serviceName,
        'userinfo',
        [
          'methods' => [
            'get' => [
              'path' => 'oauth2/v2/userinfo',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->userinfo_v2_me = new Oauth2\Resource\UserinfoV2Me(
        $this,
        $this->serviceName,
        'me',
        [
          'methods' => [
            'get' => [
              'path' => 'userinfo/v2/me',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->base_methods = new Resource(
        $this,
        $this->serviceName,
        '',
        [
          'methods' => [
            'tokeninfo' => [
              'path' => 'oauth2/v2/tokeninfo',
              'httpMethod' => 'POST',
              'parameters' => [
                'access_token' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'id_token' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
  }
  
  public function tokeninfo($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->base_methods->call('tokeninfo', [$params], Tokeninfo::class);
  }
}


class_alias(Oauth2::class, 'Google_Service_Oauth2');
