<?php


namespace Google\Service\Fcmdata;

class GoogleFirebaseFcmDataV1beta1ListAndroidDeliveryDataResponse extends \Google\Collection
{
  protected $collection_key = 'androidDeliveryData';
  protected $androidDeliveryDataType = GoogleFirebaseFcmDataV1beta1AndroidDeliveryData::class;
  protected $androidDeliveryDataDataType = 'array';
  
  public $nextPageToken;

  
  public function setAndroidDeliveryData($androidDeliveryData)
  {
    $this->androidDeliveryData = $androidDeliveryData;
  }
  
  public function getAndroidDeliveryData()
  {
    return $this->androidDeliveryData;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleFirebaseFcmDataV1beta1ListAndroidDeliveryDataResponse::class, 'Google_Service_Fcmdata_GoogleFirebaseFcmDataV1beta1ListAndroidDeliveryDataResponse');
