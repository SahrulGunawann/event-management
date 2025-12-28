<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecuritySettings extends \Google\Model
{
  
  public $mlRetrainingFeedbackEnabled;
  
  public $name;

  
  public function setMlRetrainingFeedbackEnabled($mlRetrainingFeedbackEnabled)
  {
    $this->mlRetrainingFeedbackEnabled = $mlRetrainingFeedbackEnabled;
  }
  
  public function getMlRetrainingFeedbackEnabled()
  {
    return $this->mlRetrainingFeedbackEnabled;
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


class_alias(GoogleCloudApigeeV1SecuritySettings::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecuritySettings');
