<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Subscription extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApigeeV1Subscription::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Subscription');
