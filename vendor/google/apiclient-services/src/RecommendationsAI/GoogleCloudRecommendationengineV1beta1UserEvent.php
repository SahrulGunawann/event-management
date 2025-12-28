<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1UserEvent extends \Google\Model
{
  
  public const EVENT_SOURCE_EVENT_SOURCE_UNSPECIFIED = 'EVENT_SOURCE_UNSPECIFIED';
  
  public const EVENT_SOURCE_AUTOML = 'AUTOML';
  
  public const EVENT_SOURCE_ECOMMERCE = 'ECOMMERCE';
  
  public const EVENT_SOURCE_BATCH_UPLOAD = 'BATCH_UPLOAD';
  protected $eventDetailType = GoogleCloudRecommendationengineV1beta1EventDetail::class;
  protected $eventDetailDataType = '';
  
  public $eventSource;
  
  public $eventTime;
  
  public $eventType;
  protected $productEventDetailType = GoogleCloudRecommendationengineV1beta1ProductEventDetail::class;
  protected $productEventDetailDataType = '';
  protected $userInfoType = GoogleCloudRecommendationengineV1beta1UserInfo::class;
  protected $userInfoDataType = '';

  
  public function setEventDetail(GoogleCloudRecommendationengineV1beta1EventDetail $eventDetail)
  {
    $this->eventDetail = $eventDetail;
  }
  
  public function getEventDetail()
  {
    return $this->eventDetail;
  }
  
  public function setEventSource($eventSource)
  {
    $this->eventSource = $eventSource;
  }
  
  public function getEventSource()
  {
    return $this->eventSource;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setProductEventDetail(GoogleCloudRecommendationengineV1beta1ProductEventDetail $productEventDetail)
  {
    $this->productEventDetail = $productEventDetail;
  }
  
  public function getProductEventDetail()
  {
    return $this->productEventDetail;
  }
  
  public function setUserInfo(GoogleCloudRecommendationengineV1beta1UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1UserEvent::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1UserEvent');
