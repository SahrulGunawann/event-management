<?php


namespace Google\Service\FirebaseAppDistribution\Resource;

use Google\Service\FirebaseAppDistribution\GoogleFirebaseAppdistroV1UploadReleaseRequest;
use Google\Service\FirebaseAppDistribution\GoogleLongrunningOperation;


class Media extends \Google\Service\Resource
{
  
  public function upload($app, GoogleFirebaseAppdistroV1UploadReleaseRequest $postBody, $optParams = [])
  {
    $params = ['app' => $app, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Media::class, 'Google_Service_FirebaseAppDistribution_Resource_Media');
