<?php


namespace Google\Service\CloudHealthcare;

class Result extends \Google\Model
{
  protected $consentDetailsType = ConsentEvaluation::class;
  protected $consentDetailsDataType = 'map';
  
  public $consented;
  
  public $dataId;

  
  public function setConsentDetails($consentDetails)
  {
    $this->consentDetails = $consentDetails;
  }
  
  public function getConsentDetails()
  {
    return $this->consentDetails;
  }
  
  public function setConsented($consented)
  {
    $this->consented = $consented;
  }
  
  public function getConsented()
  {
    return $this->consented;
  }
  
  public function setDataId($dataId)
  {
    $this->dataId = $dataId;
  }
  
  public function getDataId()
  {
    return $this->dataId;
  }
}


class_alias(Result::class, 'Google_Service_CloudHealthcare_Result');
