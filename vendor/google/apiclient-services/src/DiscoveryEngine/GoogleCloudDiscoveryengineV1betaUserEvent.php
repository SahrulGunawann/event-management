<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaUserEvent extends \Google\Collection
{
  protected $collection_key = 'tagIds';
  protected $attributesType = GoogleCloudDiscoveryengineV1betaCustomAttribute::class;
  protected $attributesDataType = 'map';
  
  public $attributionToken;
  protected $completionInfoType = GoogleCloudDiscoveryengineV1betaCompletionInfo::class;
  protected $completionInfoDataType = '';
  
  public $directUserRequest;
  protected $documentsType = GoogleCloudDiscoveryengineV1betaDocumentInfo::class;
  protected $documentsDataType = 'array';
  
  public $eventTime;
  
  public $eventType;
  
  public $filter;
  protected $mediaInfoType = GoogleCloudDiscoveryengineV1betaMediaInfo::class;
  protected $mediaInfoDataType = '';
  protected $pageInfoType = GoogleCloudDiscoveryengineV1betaPageInfo::class;
  protected $pageInfoDataType = '';
  protected $panelType = GoogleCloudDiscoveryengineV1betaPanelInfo::class;
  protected $panelDataType = '';
  
  public $promotionIds;
  protected $searchInfoType = GoogleCloudDiscoveryengineV1betaSearchInfo::class;
  protected $searchInfoDataType = '';
  
  public $sessionId;
  
  public $tagIds;
  protected $transactionInfoType = GoogleCloudDiscoveryengineV1betaTransactionInfo::class;
  protected $transactionInfoDataType = '';
  protected $userInfoType = GoogleCloudDiscoveryengineV1betaUserInfo::class;
  protected $userInfoDataType = '';
  
  public $userPseudoId;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setAttributionToken($attributionToken)
  {
    $this->attributionToken = $attributionToken;
  }
  
  public function getAttributionToken()
  {
    return $this->attributionToken;
  }
  
  public function setCompletionInfo(GoogleCloudDiscoveryengineV1betaCompletionInfo $completionInfo)
  {
    $this->completionInfo = $completionInfo;
  }
  
  public function getCompletionInfo()
  {
    return $this->completionInfo;
  }
  
  public function setDirectUserRequest($directUserRequest)
  {
    $this->directUserRequest = $directUserRequest;
  }
  
  public function getDirectUserRequest()
  {
    return $this->directUserRequest;
  }
  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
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
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMediaInfo(GoogleCloudDiscoveryengineV1betaMediaInfo $mediaInfo)
  {
    $this->mediaInfo = $mediaInfo;
  }
  
  public function getMediaInfo()
  {
    return $this->mediaInfo;
  }
  
  public function setPageInfo(GoogleCloudDiscoveryengineV1betaPageInfo $pageInfo)
  {
    $this->pageInfo = $pageInfo;
  }
  
  public function getPageInfo()
  {
    return $this->pageInfo;
  }
  
  public function setPanel(GoogleCloudDiscoveryengineV1betaPanelInfo $panel)
  {
    $this->panel = $panel;
  }
  
  public function getPanel()
  {
    return $this->panel;
  }
  
  public function setPromotionIds($promotionIds)
  {
    $this->promotionIds = $promotionIds;
  }
  
  public function getPromotionIds()
  {
    return $this->promotionIds;
  }
  
  public function setSearchInfo(GoogleCloudDiscoveryengineV1betaSearchInfo $searchInfo)
  {
    $this->searchInfo = $searchInfo;
  }
  
  public function getSearchInfo()
  {
    return $this->searchInfo;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
  
  public function setTagIds($tagIds)
  {
    $this->tagIds = $tagIds;
  }
  
  public function getTagIds()
  {
    return $this->tagIds;
  }
  
  public function setTransactionInfo(GoogleCloudDiscoveryengineV1betaTransactionInfo $transactionInfo)
  {
    $this->transactionInfo = $transactionInfo;
  }
  
  public function getTransactionInfo()
  {
    return $this->transactionInfo;
  }
  
  public function setUserInfo(GoogleCloudDiscoveryengineV1betaUserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
  
  public function setUserPseudoId($userPseudoId)
  {
    $this->userPseudoId = $userPseudoId;
  }
  
  public function getUserPseudoId()
  {
    return $this->userPseudoId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaUserEvent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaUserEvent');
