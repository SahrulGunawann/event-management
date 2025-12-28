<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AccessRemove extends \Google\Model
{
  
  public $name;
  
  public $success;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
}


class_alias(GoogleCloudApigeeV1AccessRemove::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AccessRemove');
