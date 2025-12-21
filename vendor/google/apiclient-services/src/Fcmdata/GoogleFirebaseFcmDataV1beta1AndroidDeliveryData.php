<?php


namespace Google\Service\Fcmdata;

class GoogleFirebaseFcmDataV1beta1AndroidDeliveryData extends \Google\Model
{
  
  public $analyticsLabel;
  
  public $appId;
  protected $dataType = GoogleFirebaseFcmDataV1beta1Data::class;
  protected $dataDataType = '';
  protected $dateType = GoogleTypeDate::class;
  protected $dateDataType = '';

  
  public function setAnalyticsLabel($analyticsLabel)
  {
    $this->analyticsLabel = $analyticsLabel;
  }
  
  public function getAnalyticsLabel()
  {
    return $this->analyticsLabel;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setData(GoogleFirebaseFcmDataV1beta1Data $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDate(GoogleTypeDate $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
}


class_alias(GoogleFirebaseFcmDataV1beta1AndroidDeliveryData::class, 'Google_Service_Fcmdata_GoogleFirebaseFcmDataV1beta1AndroidDeliveryData');
