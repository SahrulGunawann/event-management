<?php


namespace Google\Service\BinaryAuthorization;

class SlsaCheck extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $rulesType = VerificationRule::class;
  protected $rulesDataType = 'array';

  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(SlsaCheck::class, 'Google_Service_BinaryAuthorization_SlsaCheck');
