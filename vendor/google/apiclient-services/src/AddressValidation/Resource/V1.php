<?php


namespace Google\Service\AddressValidation\Resource;

use Google\Service\AddressValidation\GoogleMapsAddressvalidationV1ProvideValidationFeedbackRequest;
use Google\Service\AddressValidation\GoogleMapsAddressvalidationV1ProvideValidationFeedbackResponse;
use Google\Service\AddressValidation\GoogleMapsAddressvalidationV1ValidateAddressRequest;
use Google\Service\AddressValidation\GoogleMapsAddressvalidationV1ValidateAddressResponse;


class V1 extends \Google\Service\Resource
{
  
  public function provideValidationFeedback(GoogleMapsAddressvalidationV1ProvideValidationFeedbackRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('provideValidationFeedback', [$params], GoogleMapsAddressvalidationV1ProvideValidationFeedbackResponse::class);
  }
  
  public function validateAddress(GoogleMapsAddressvalidationV1ValidateAddressRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('validateAddress', [$params], GoogleMapsAddressvalidationV1ValidateAddressResponse::class);
  }
}


class_alias(V1::class, 'Google_Service_AddressValidation_Resource_V1');
