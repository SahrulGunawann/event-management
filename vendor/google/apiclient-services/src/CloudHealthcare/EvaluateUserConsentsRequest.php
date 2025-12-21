<?php


namespace Google\Service\CloudHealthcare;

class EvaluateUserConsentsRequest extends \Google\Model
{
  
  public const RESPONSE_VIEW_RESPONSE_VIEW_UNSPECIFIED = 'RESPONSE_VIEW_UNSPECIFIED';
  
  public const RESPONSE_VIEW_BASIC = 'BASIC';
  
  public const RESPONSE_VIEW_FULL = 'FULL';
  protected $consentListType = ConsentList::class;
  protected $consentListDataType = '';
  
  public $pageSize;
  
  public $pageToken;
  
  public $requestAttributes;
  
  public $resourceAttributes;
  
  public $responseView;
  
  public $userId;

  
  public function setConsentList(ConsentList $consentList)
  {
    $this->consentList = $consentList;
  }
  
  public function getConsentList()
  {
    return $this->consentList;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setRequestAttributes($requestAttributes)
  {
    $this->requestAttributes = $requestAttributes;
  }
  
  public function getRequestAttributes()
  {
    return $this->requestAttributes;
  }
  
  public function setResourceAttributes($resourceAttributes)
  {
    $this->resourceAttributes = $resourceAttributes;
  }
  
  public function getResourceAttributes()
  {
    return $this->resourceAttributes;
  }
  
  public function setResponseView($responseView)
  {
    $this->responseView = $responseView;
  }
  
  public function getResponseView()
  {
    return $this->responseView;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(EvaluateUserConsentsRequest::class, 'Google_Service_CloudHealthcare_EvaluateUserConsentsRequest');
