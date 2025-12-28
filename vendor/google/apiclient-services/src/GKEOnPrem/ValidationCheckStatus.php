<?php


namespace Google\Service\GKEOnPrem;

class ValidationCheckStatus extends \Google\Collection
{
  protected $collection_key = 'result';
  protected $resultType = ValidationCheckResult::class;
  protected $resultDataType = 'array';

  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(ValidationCheckStatus::class, 'Google_Service_GKEOnPrem_ValidationCheckStatus');
