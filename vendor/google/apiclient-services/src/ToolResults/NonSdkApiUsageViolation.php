<?php


namespace Google\Service\ToolResults;

class NonSdkApiUsageViolation extends \Google\Collection
{
  protected $collection_key = 'apiSignatures';
  
  public $apiSignatures;
  
  public $uniqueApis;

  
  public function setApiSignatures($apiSignatures)
  {
    $this->apiSignatures = $apiSignatures;
  }
  
  public function getApiSignatures()
  {
    return $this->apiSignatures;
  }
  
  public function setUniqueApis($uniqueApis)
  {
    $this->uniqueApis = $uniqueApis;
  }
  
  public function getUniqueApis()
  {
    return $this->uniqueApis;
  }
}


class_alias(NonSdkApiUsageViolation::class, 'Google_Service_ToolResults_NonSdkApiUsageViolation');
