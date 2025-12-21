<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListRatePlansResponse extends \Google\Collection
{
  protected $collection_key = 'ratePlans';
  
  public $nextStartKey;
  protected $ratePlansType = GoogleCloudApigeeV1RatePlan::class;
  protected $ratePlansDataType = 'array';

  
  public function setNextStartKey($nextStartKey)
  {
    $this->nextStartKey = $nextStartKey;
  }
  
  public function getNextStartKey()
  {
    return $this->nextStartKey;
  }
  
  public function setRatePlans($ratePlans)
  {
    $this->ratePlans = $ratePlans;
  }
  
  public function getRatePlans()
  {
    return $this->ratePlans;
  }
}


class_alias(GoogleCloudApigeeV1ListRatePlansResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListRatePlansResponse');
