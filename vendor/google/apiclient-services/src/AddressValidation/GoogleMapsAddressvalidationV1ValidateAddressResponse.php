<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1ValidateAddressResponse extends \Google\Model
{
  
  public $responseId;
  protected $resultType = GoogleMapsAddressvalidationV1ValidationResult::class;
  protected $resultDataType = '';

  
  public function setResponseId($responseId)
  {
    $this->responseId = $responseId;
  }
  
  public function getResponseId()
  {
    return $this->responseId;
  }
  
  public function setResult(GoogleMapsAddressvalidationV1ValidationResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(GoogleMapsAddressvalidationV1ValidateAddressResponse::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1ValidateAddressResponse');
