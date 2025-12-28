<?php


namespace Google\Service\Dns;

class GoogleIamV1GetIamPolicyRequest extends \Google\Model
{
  protected $optionsType = GoogleIamV1GetPolicyOptions::class;
  protected $optionsDataType = '';

  
  public function setOptions(GoogleIamV1GetPolicyOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
}


class_alias(GoogleIamV1GetIamPolicyRequest::class, 'Google_Service_Dns_GoogleIamV1GetIamPolicyRequest');
