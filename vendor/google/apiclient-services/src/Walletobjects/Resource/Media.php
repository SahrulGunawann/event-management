<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\Media as MediaModel;
use Google\Service\Walletobjects\TransitObjectUploadRotatingBarcodeValuesRequest;
use Google\Service\Walletobjects\TransitObjectUploadRotatingBarcodeValuesResponse;


class Media extends \Google\Service\Resource
{
  
  public function download($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params], MediaModel::class);
  }
  
  public function upload($resourceId, TransitObjectUploadRotatingBarcodeValuesRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], TransitObjectUploadRotatingBarcodeValuesResponse::class);
  }
}


class_alias(Media::class, 'Google_Service_Walletobjects_Resource_Media');
