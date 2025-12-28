<?php


namespace Google\Service\MyBusinessVerifications;

class FetchVerificationOptionsRequest extends \Google\Model
{
  protected $contextType = ServiceBusinessContext::class;
  protected $contextDataType = '';
  
  public $languageCode;

  
  public function setContext(ServiceBusinessContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(FetchVerificationOptionsRequest::class, 'Google_Service_MyBusinessVerifications_FetchVerificationOptionsRequest');
