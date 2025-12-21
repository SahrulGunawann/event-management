<?php


namespace Google\Service;

use Google\Client;


class IdentityToolkit extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";
  
  const FIREBASE =
      "https://www.googleapis.com/auth/firebase";

  public $relyingparty;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://www.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://www.UNIVERSE_DOMAIN/';
    $this->servicePath = 'identitytoolkit/v3/relyingparty/';
    $this->batchPath = 'batch/identitytoolkit/v3';
    $this->version = 'v3';
    $this->serviceName = 'identitytoolkit';

    $this->relyingparty = new IdentityToolkit\Resource\Relyingparty(
        $this,
        $this->serviceName,
        'relyingparty',
        [
          'methods' => [
            'createAuthUri' => [
              'path' => 'createAuthUri',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'deleteAccount' => [
              'path' => 'deleteAccount',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'downloadAccount' => [
              'path' => 'downloadAccount',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'emailLinkSignin' => [
              'path' => 'emailLinkSignin',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'getAccountInfo' => [
              'path' => 'getAccountInfo',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'getOobConfirmationCode' => [
              'path' => 'getOobConfirmationCode',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'getProjectConfig' => [
              'path' => 'getProjectConfig',
              'httpMethod' => 'GET',
              'parameters' => [
                'delegatedProjectNumber' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'projectNumber' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'getPublicKeys' => [
              'path' => 'publicKeys',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],'getRecaptchaParam' => [
              'path' => 'getRecaptchaParam',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],'resetPassword' => [
              'path' => 'resetPassword',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'sendVerificationCode' => [
              'path' => 'sendVerificationCode',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'setAccountInfo' => [
              'path' => 'setAccountInfo',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'setProjectConfig' => [
              'path' => 'setProjectConfig',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'signOutUser' => [
              'path' => 'signOutUser',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'signupNewUser' => [
              'path' => 'signupNewUser',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'uploadAccount' => [
              'path' => 'uploadAccount',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'verifyAssertion' => [
              'path' => 'verifyAssertion',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'verifyCustomToken' => [
              'path' => 'verifyCustomToken',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'verifyPassword' => [
              'path' => 'verifyPassword',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'verifyPhoneNumber' => [
              'path' => 'verifyPhoneNumber',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(IdentityToolkit::class, 'Google_Service_IdentityToolkit');
