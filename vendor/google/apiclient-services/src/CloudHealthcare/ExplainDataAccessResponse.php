<?php


namespace Google\Service\CloudHealthcare;

class ExplainDataAccessResponse extends \Google\Collection
{
  protected $collection_key = 'consentScopes';
  protected $consentScopesType = ExplainDataAccessConsentScope::class;
  protected $consentScopesDataType = 'array';
  
  public $warning;

  
  public function setConsentScopes($consentScopes)
  {
    $this->consentScopes = $consentScopes;
  }
  
  public function getConsentScopes()
  {
    return $this->consentScopes;
  }
  
  public function setWarning($warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(ExplainDataAccessResponse::class, 'Google_Service_CloudHealthcare_ExplainDataAccessResponse');
