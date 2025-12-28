<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3CompareVersionsResponse extends \Google\Model
{
  
  public $baseVersionContentJson;
  
  public $compareTime;
  
  public $targetVersionContentJson;

  
  public function setBaseVersionContentJson($baseVersionContentJson)
  {
    $this->baseVersionContentJson = $baseVersionContentJson;
  }
  
  public function getBaseVersionContentJson()
  {
    return $this->baseVersionContentJson;
  }
  
  public function setCompareTime($compareTime)
  {
    $this->compareTime = $compareTime;
  }
  
  public function getCompareTime()
  {
    return $this->compareTime;
  }
  
  public function setTargetVersionContentJson($targetVersionContentJson)
  {
    $this->targetVersionContentJson = $targetVersionContentJson;
  }
  
  public function getTargetVersionContentJson()
  {
    return $this->targetVersionContentJson;
  }
}


class_alias(GoogleCloudDialogflowCxV3CompareVersionsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3CompareVersionsResponse');
