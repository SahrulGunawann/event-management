<?php


namespace Google\Service\DataLabeling\Resource;

use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1LabelTextRequest;
use Google\Service\DataLabeling\GoogleLongrunningOperation;


class ProjectsDatasetsText extends \Google\Service\Resource
{
  
  public function label($parent, GoogleCloudDatalabelingV1beta1LabelTextRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('label', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsDatasetsText::class, 'Google_Service_DataLabeling_Resource_ProjectsDatasetsText');
