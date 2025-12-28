<?php


namespace Google\Service\CloudHealthcare;

class ApplyAdminConsentsErrorDetail extends \Google\Collection
{
  protected $collection_key = 'consentErrors';
  protected $consentErrorsType = ConsentErrors::class;
  protected $consentErrorsDataType = 'array';
  
  public $existingOperationId;

  
  public function setConsentErrors($consentErrors)
  {
    $this->consentErrors = $consentErrors;
  }
  
  public function getConsentErrors()
  {
    return $this->consentErrors;
  }
  
  public function setExistingOperationId($existingOperationId)
  {
    $this->existingOperationId = $existingOperationId;
  }
  
  public function getExistingOperationId()
  {
    return $this->existingOperationId;
  }
}


class_alias(ApplyAdminConsentsErrorDetail::class, 'Google_Service_CloudHealthcare_ApplyAdminConsentsErrorDetail');
