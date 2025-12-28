<?php


namespace Google\Service\AnalyticsData;

class ComparisonMetadata extends \Google\Model
{
  
  public $apiName;
  
  public $description;
  
  public $uiName;

  
  public function setApiName($apiName)
  {
    $this->apiName = $apiName;
  }
  
  public function getApiName()
  {
    return $this->apiName;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setUiName($uiName)
  {
    $this->uiName = $uiName;
  }
  
  public function getUiName()
  {
    return $this->uiName;
  }
}


class_alias(ComparisonMetadata::class, 'Google_Service_AnalyticsData_ComparisonMetadata');
