<?php


namespace Google\Service\SecurityPosture;

class GoogleCloudSecuritypostureV1PolicyRuleStringValues extends \Google\Collection
{
  protected $collection_key = 'deniedValues';
  
  public $allowedValues;
  
  public $deniedValues;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  
  public function setDeniedValues($deniedValues)
  {
    $this->deniedValues = $deniedValues;
  }
  
  public function getDeniedValues()
  {
    return $this->deniedValues;
  }
}


class_alias(GoogleCloudSecuritypostureV1PolicyRuleStringValues::class, 'Google_Service_SecurityPosture_GoogleCloudSecuritypostureV1PolicyRuleStringValues');
