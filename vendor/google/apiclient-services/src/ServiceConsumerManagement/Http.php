<?php


namespace Google\Service\ServiceConsumerManagement;

class Http extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $fullyDecodeReservedExpansion;
  protected $rulesType = HttpRule::class;
  protected $rulesDataType = 'array';

  
  public function setFullyDecodeReservedExpansion($fullyDecodeReservedExpansion)
  {
    $this->fullyDecodeReservedExpansion = $fullyDecodeReservedExpansion;
  }
  
  public function getFullyDecodeReservedExpansion()
  {
    return $this->fullyDecodeReservedExpansion;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(Http::class, 'Google_Service_ServiceConsumerManagement_Http');
