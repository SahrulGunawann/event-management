<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RateRange extends \Google\Model
{
  
  public $end;
  protected $feeType = GoogleTypeMoney::class;
  protected $feeDataType = '';
  
  public $start;

  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setFee(GoogleTypeMoney $fee)
  {
    $this->fee = $fee;
  }
  
  public function getFee()
  {
    return $this->fee;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(GoogleCloudApigeeV1RateRange::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RateRange');
