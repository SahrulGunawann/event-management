<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1ProvideValidationFeedbackRequest extends \Google\Model
{
  
  public const CONCLUSION_VALIDATION_CONCLUSION_UNSPECIFIED = 'VALIDATION_CONCLUSION_UNSPECIFIED';
  
  public const CONCLUSION_VALIDATED_VERSION_USED = 'VALIDATED_VERSION_USED';
  
  public const CONCLUSION_USER_VERSION_USED = 'USER_VERSION_USED';
  
  public const CONCLUSION_UNVALIDATED_VERSION_USED = 'UNVALIDATED_VERSION_USED';
  
  public const CONCLUSION_UNUSED = 'UNUSED';
  
  public $conclusion;
  
  public $responseId;

  
  public function setConclusion($conclusion)
  {
    $this->conclusion = $conclusion;
  }
  
  public function getConclusion()
  {
    return $this->conclusion;
  }
  
  public function setResponseId($responseId)
  {
    $this->responseId = $responseId;
  }
  
  public function getResponseId()
  {
    return $this->responseId;
  }
}


class_alias(GoogleMapsAddressvalidationV1ProvideValidationFeedbackRequest::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1ProvideValidationFeedbackRequest');
