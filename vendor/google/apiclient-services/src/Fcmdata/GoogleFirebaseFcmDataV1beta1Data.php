<?php


namespace Google\Service\Fcmdata;

class GoogleFirebaseFcmDataV1beta1Data extends \Google\Model
{
  
  public $countMessagesAccepted;
  
  public $countNotificationsAccepted;
  protected $deliveryPerformancePercentsType = GoogleFirebaseFcmDataV1beta1DeliveryPerformancePercents::class;
  protected $deliveryPerformancePercentsDataType = '';
  protected $messageInsightPercentsType = GoogleFirebaseFcmDataV1beta1MessageInsightPercents::class;
  protected $messageInsightPercentsDataType = '';
  protected $messageOutcomePercentsType = GoogleFirebaseFcmDataV1beta1MessageOutcomePercents::class;
  protected $messageOutcomePercentsDataType = '';
  protected $proxyNotificationInsightPercentsType = GoogleFirebaseFcmDataV1beta1ProxyNotificationInsightPercents::class;
  protected $proxyNotificationInsightPercentsDataType = '';

  
  public function setCountMessagesAccepted($countMessagesAccepted)
  {
    $this->countMessagesAccepted = $countMessagesAccepted;
  }
  
  public function getCountMessagesAccepted()
  {
    return $this->countMessagesAccepted;
  }
  
  public function setCountNotificationsAccepted($countNotificationsAccepted)
  {
    $this->countNotificationsAccepted = $countNotificationsAccepted;
  }
  
  public function getCountNotificationsAccepted()
  {
    return $this->countNotificationsAccepted;
  }
  
  public function setDeliveryPerformancePercents(GoogleFirebaseFcmDataV1beta1DeliveryPerformancePercents $deliveryPerformancePercents)
  {
    $this->deliveryPerformancePercents = $deliveryPerformancePercents;
  }
  
  public function getDeliveryPerformancePercents()
  {
    return $this->deliveryPerformancePercents;
  }
  
  public function setMessageInsightPercents(GoogleFirebaseFcmDataV1beta1MessageInsightPercents $messageInsightPercents)
  {
    $this->messageInsightPercents = $messageInsightPercents;
  }
  
  public function getMessageInsightPercents()
  {
    return $this->messageInsightPercents;
  }
  
  public function setMessageOutcomePercents(GoogleFirebaseFcmDataV1beta1MessageOutcomePercents $messageOutcomePercents)
  {
    $this->messageOutcomePercents = $messageOutcomePercents;
  }
  
  public function getMessageOutcomePercents()
  {
    return $this->messageOutcomePercents;
  }
  
  public function setProxyNotificationInsightPercents(GoogleFirebaseFcmDataV1beta1ProxyNotificationInsightPercents $proxyNotificationInsightPercents)
  {
    $this->proxyNotificationInsightPercents = $proxyNotificationInsightPercents;
  }
  
  public function getProxyNotificationInsightPercents()
  {
    return $this->proxyNotificationInsightPercents;
  }
}


class_alias(GoogleFirebaseFcmDataV1beta1Data::class, 'Google_Service_Fcmdata_GoogleFirebaseFcmDataV1beta1Data');
