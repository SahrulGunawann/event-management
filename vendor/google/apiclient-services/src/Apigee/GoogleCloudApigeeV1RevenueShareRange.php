<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RevenueShareRange extends \Google\Model
{
  
  public $end;
  
  public $sharePercentage;
  
  public $start;

  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  public function setSharePercentage($sharePercentage)
  {
    $this->sharePercentage = $sharePercentage;
  }
  public function getSharePercentage()
  {
    return $this->sharePercentage;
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


class_alias(GoogleCloudApigeeV1RevenueShareRange::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RevenueShareRange');
