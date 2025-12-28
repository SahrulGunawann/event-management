<?php


namespace Google\Service\BigQueryDataPolicyService;

class GetIamPolicyRequest extends \Google\Model
{
  protected $optionsType = GetPolicyOptions::class;
  protected $optionsDataType = '';

  
  public function setOptions(GetPolicyOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
}


class_alias(GetIamPolicyRequest::class, 'Google_Service_BigQueryDataPolicyService_GetIamPolicyRequest');
