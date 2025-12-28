<?php


namespace Google\Service\CloudHealthcare;

class CheckDataAccessRequest extends \Google\Model
{
  
  public const RESPONSE_VIEW_RESPONSE_VIEW_UNSPECIFIED = 'RESPONSE_VIEW_UNSPECIFIED';
  
  public const RESPONSE_VIEW_BASIC = 'BASIC';
  
  public const RESPONSE_VIEW_FULL = 'FULL';
  protected $consentListType = ConsentList::class;
  protected $consentListDataType = '';
  
  public $dataId;
  
  public $requestAttributes;
  
  public $responseView;

  
  public function setConsentList(ConsentList $consentList)
  {
    $this->consentList = $consentList;
  }
  
  public function getConsentList()
  {
    return $this->consentList;
  }
  
  public function setDataId($dataId)
  {
    $this->dataId = $dataId;
  }
  
  public function getDataId()
  {
    return $this->dataId;
  }
  
  public function setRequestAttributes($requestAttributes)
  {
    $this->requestAttributes = $requestAttributes;
  }
  
  public function getRequestAttributes()
  {
    return $this->requestAttributes;
  }
  
  public function setResponseView($responseView)
  {
    $this->responseView = $responseView;
  }
  
  public function getResponseView()
  {
    return $this->responseView;
  }
}


class_alias(CheckDataAccessRequest::class, 'Google_Service_CloudHealthcare_CheckDataAccessRequest');
