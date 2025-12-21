<?php


namespace Google\Service\CloudHealthcare;

class CheckDataAccessResponse extends \Google\Model
{
  protected $consentDetailsType = ConsentEvaluation::class;
  protected $consentDetailsDataType = 'map';
  
  public $consented;

  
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
}


class_alias(CheckDataAccessResponse::class, 'Google_Service_CloudHealthcare_CheckDataAccessResponse');
