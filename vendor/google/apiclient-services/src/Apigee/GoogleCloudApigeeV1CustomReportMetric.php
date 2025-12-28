<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1CustomReportMetric extends \Google\Model
{
  
  public $function;
  
  public $name;

  
  public function setFunction($function)
  {
    $this->function = $function;
  }
  
  public function getFunction()
  {
    return $this->function;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApigeeV1CustomReportMetric::class, 'Google_Service_Apigee_GoogleCloudApigeeV1CustomReportMetric');
