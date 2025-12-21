<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPeopleAnswerPersonAnswerCard extends \Google\Collection
{
  
  public const RESPONSE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const RESPONSE_STATUS_SUCCESS = 'SUCCESS';
  
  public const RESPONSE_STATUS_MISSING_PERSON = 'MISSING_PERSON';
  
  public const RESPONSE_STATUS_MISSING_DATA = 'MISSING_DATA';
  protected $collection_key = 'answer';
  protected $answerType = SafeHtmlProto::class;
  protected $answerDataType = 'array';
  protected $answerTextType = EnterpriseTopazSidekickAnswerAnswerList::class;
  protected $answerTextDataType = '';
  protected $disambiguationInfoType = EnterpriseTopazSidekickPeopleAnswerDisambiguationInfo::class;
  protected $disambiguationInfoDataType = '';
  protected $headerType = EnterpriseTopazSidekickPeopleAnswerPeopleAnswerCardHeader::class;
  protected $headerDataType = '';
  
  public $responseStatus;
  
  public $statusMessage;
  protected $subjectType = EnterpriseTopazSidekickCommonPerson::class;
  protected $subjectDataType = '';

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setAnswerText(EnterpriseTopazSidekickAnswerAnswerList $answerText)
  {
    $this->answerText = $answerText;
  }
  
  public function getAnswerText()
  {
    return $this->answerText;
  }
  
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


class_alias(EnterpriseTopazSidekickPeopleAnswerPersonAnswerCard::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPeopleAnswerPersonAnswerCard');
