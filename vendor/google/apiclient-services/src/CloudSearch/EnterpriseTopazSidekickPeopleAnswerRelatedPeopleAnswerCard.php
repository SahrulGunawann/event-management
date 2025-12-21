<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPeopleAnswerRelatedPeopleAnswerCard extends \Google\Collection
{
  
  public const RELATION_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const RELATION_TYPE_DIRECT_REPORTS = 'DIRECT_REPORTS';
  
  public const RELATION_TYPE_MANAGER = 'MANAGER';
  
  public const RELATION_TYPE_PEERS = 'PEERS';
  
  public const RESPONSE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const RESPONSE_STATUS_SUCCESS = 'SUCCESS';
  
  public const RESPONSE_STATUS_MISSING_PERSON = 'MISSING_PERSON';
  
  public const RESPONSE_STATUS_MISSING_DATA = 'MISSING_DATA';
  protected $collection_key = 'relatedPeople';
  protected $disambiguationInfoType = EnterpriseTopazSidekickPeopleAnswerDisambiguationInfo::class;
  protected $disambiguationInfoDataType = '';
  protected $headerType = EnterpriseTopazSidekickPeopleAnswerPeopleAnswerCardHeader::class;
  protected $headerDataType = '';
  protected $relatedPeopleType = EnterpriseTopazSidekickCommonPerson::class;
  protected $relatedPeopleDataType = 'array';
  
  public $relationType;
  
  public $responseStatus;
  
  public $statusMessage;
  protected $subjectType = EnterpriseTopazSidekickCommonPerson::class;
  protected $subjectDataType = '';

  
  public function setDisambiguationInfo(EnterpriseTopazSidekickPeopleAnswerDisambiguationInfo $disambiguationInfo)
  {
    $this->disambiguationInfo = $disambiguationInfo;
  }
  
  public function getDisambiguationInfo()
  {
    return $this->disambiguationInfo;
  }
  
  public function setHeader(EnterpriseTopazSidekickPeopleAnswerPeopleAnswerCardHeader $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setRelatedPeople($relatedPeople)
  {
    $this->relatedPeople = $relatedPeople;
  }
  
  public function getRelatedPeople()
  {
    return $this->relatedPeople;
  }
  
  public function setRelationType($relationType)
  {
    $this->relationType = $relationType;
  }
  
  public function getRelationType()
  {
    return $this->relationType;
  }
  
  public function setResponseStatus($responseStatus)
  {
    $this->responseStatus = $responseStatus;
  }
  
  public function getResponseStatus()
  {
    return $this->responseStatus;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setSubject(EnterpriseTopazSidekickCommonPerson $subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(EnterpriseTopazSidekickPeopleAnswerRelatedPeopleAnswerCard::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPeopleAnswerRelatedPeopleAnswerCard');
