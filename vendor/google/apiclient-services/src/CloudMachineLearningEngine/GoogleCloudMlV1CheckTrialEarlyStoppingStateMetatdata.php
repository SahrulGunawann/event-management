<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1CheckTrialEarlyStoppingStateMetatdata extends \Google\Model
{
  
  public $createTime;
  
  public $study;
  
  public $trial;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setStudy($study)
  {
    $this->study = $study;
  }
  
  public function getStudy()
  {
    return $this->study;
  }
  
  public function setTrial($trial)
  {
    $this->trial = $trial;
  }
  
  public function getTrial()
  {
    return $this->trial;
  }
}


class_alias(GoogleCloudMlV1CheckTrialEarlyStoppingStateMetatdata::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1CheckTrialEarlyStoppingStateMetatdata');
