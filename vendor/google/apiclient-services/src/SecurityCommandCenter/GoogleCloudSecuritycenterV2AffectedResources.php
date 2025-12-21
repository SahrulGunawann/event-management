<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AffectedResources extends \Google\Model
{
  
  public $count;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
}


class_alias(GoogleCloudSecuritycenterV2AffectedResources::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AffectedResources');
