<?php


namespace Google\Service\DataLabeling\Resource;

use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1LabelImageRequest;
use Google\Service\DataLabeling\GoogleLongrunningOperation;


class ProjectsDatasetsImage extends \Google\Service\Resource
{
  
  public function label($parent, GoogleCloudDatalabelingV1beta1LabelImageRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('label', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsDatasetsImage::class, 'Google_Service_DataLabeling_Resource_ProjectsDatasetsImage');
