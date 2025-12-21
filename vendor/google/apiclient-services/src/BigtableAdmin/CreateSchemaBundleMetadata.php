<?php


namespace Google\Service\BigtableAdmin;

class CreateSchemaBundleMetadata extends \Google\Model
{
  
  public $finishTime;
  
  public $name;
  
  public $requestTime;

  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
}


class_alias(CreateSchemaBundleMetadata::class, 'Google_Service_BigtableAdmin_CreateSchemaBundleMetadata');
