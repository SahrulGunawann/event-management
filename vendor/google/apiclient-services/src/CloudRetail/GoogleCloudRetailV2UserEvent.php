<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2UserEvent extends \Google\Collection
{
  protected $collection_key = 'productDetails';
  protected $attributesType = GoogleCloudRetailV2CustomAttribute::class;
  protected $attributesDataType = 'map';
  
  public $attributionToken;
  
  public $cartId;
  protected $completionDetailType = GoogleCloudRetailV2CompletionDetail::class;
  protected $completionDetailDataType = '';
  
  public $entity;
  
  public $eventTime;
  
  public $eventType;
  
  public $experimentIds;
  
  public $filter;
  
  public $offset;
  
  public $orderBy;
  
  public $pageCategories;
  
  public $pageViewId;
  protected $panelsType = GoogleCloudRetailV2PanelInfo::class;
  protected $panelsDataType = 'array';
  protected $productDetailsType = GoogleCloudRetailV2ProductDetail::class;
  protected $productDetailsDataType = 'array';
  protected $purchaseTransactionType = GoogleCloudRetailV2PurchaseTransaction::class;
  protected $purchaseTransactionDataType = '';
  
  public $referrerUri;
  
  public $searchQuery;
  
  public $sessionId;
  
  public $uri;
  protected $userInfoType = GoogleCloudRetailV2UserInfo::class;
  protected $userInfoDataType = '';
  
  public $visitorId;

  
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
  
  public function setCartId($cartId)
  {
    $this->cartId = $cartId;
  }
  
  public function getCartId()
  {
    return $this->cartId;
  }
  
  public function setCompletionDetail(GoogleCloudRetailV2CompletionDetail $completionDetail)
  {
    $this->completionDetail = $completionDetail;
  }
  
  public function getCompletionDetail()
  {
    return $this->completionDetail;
  }
  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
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
  
  public function setExperimentIds($experimentIds)
  {
    $this->experimentIds = $experimentIds;
  }
  
  public function getExperimentIds()
  {
    return $this->experimentIds;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPageCategories($pageCategories)
  {
    $this->pageCategories = $pageCategories;
  }
  
  public function getPageCategories()
  {
    return $this->pageCategories;
  }
  
  public function setPageViewId($pageViewId)
  {
    $this->pageViewId = $pageViewId;
  }
  
  public function getPageViewId()
  {
    return $this->pageViewId;
  }
  
  public function setPanels($panels)
  {
    $this->panels = $panels;
  }
  
  public function getPanels()
  {
    return $this->panels;
  }
  
  public function setProductDetails($productDetails)
  {
    $this->productDetails = $productDetails;
  }
  
  public function getProductDetails()
  {
    return $this->productDetails;
  }
  
  public function setPurchaseTransaction(GoogleCloudRetailV2PurchaseTransaction $purchaseTransaction)
  {
    $this->purchaseTransaction = $purchaseTransaction;
  }
  
  public function getPurchaseTransaction()
  {
    return $this->purchaseTransaction;
  }
  
  public function setReferrerUri($referrerUri)
  {
    $this->referrerUri = $referrerUri;
  }
  
  public function getReferrerUri()
  {
    return $this->referrerUri;
  }
  
  public function setSearchQuery($searchQuery)
  {
    $this->searchQuery = $searchQuery;
  }
  
  public function getSearchQuery()
  {
    return $this->searchQuery;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setUserInfo(GoogleCloudRetailV2UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
  
  public function setVisitorId($visitorId)
  {
    $this->visitorId = $visitorId;
  }
  
  public function getVisitorId()
  {
    return $this->visitorId;
  }
}


class_alias(GoogleCloudRetailV2UserEvent::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2UserEvent');
