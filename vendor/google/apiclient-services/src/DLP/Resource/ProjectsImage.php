<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2RedactImageRequest;
use Google\Service\DLP\GooglePrivacyDlpV2RedactImageResponse;


class ProjectsImage extends \Google\Service\Resource
{
  
  public function redact($parent, GooglePrivacyDlpV2RedactImageRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('redact', [$params], GooglePrivacyDlpV2RedactImageResponse::class);
  }
}


class_alias(ProjectsImage::class, 'Google_Service_DLP_Resource_ProjectsImage');
