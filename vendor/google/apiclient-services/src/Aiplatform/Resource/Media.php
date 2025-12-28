<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1UploadRagFileRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1UploadRagFileResponse;


class Media extends \Google\Service\Resource
{
  
  public function upload($parent, GoogleCloudAiplatformV1UploadRagFileRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], GoogleCloudAiplatformV1UploadRagFileResponse::class);
  }
}


class_alias(Media::class, 'Google_Service_Aiplatform_Resource_Media');
