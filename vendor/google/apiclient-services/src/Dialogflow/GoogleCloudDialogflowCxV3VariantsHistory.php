<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3VariantsHistory extends \Google\Model
{
  
  public $updateTime;
  protected $versionVariantsType = GoogleCloudDialogflowCxV3VersionVariants::class;
  protected $versionVariantsDataType = '';

  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersionVariants(GoogleCloudDialogflowCxV3VersionVariants $versionVariants)
  {
    $this->versionVariants = $versionVariants;
  }
  
  public function getVersionVariants()
  {
    return $this->versionVariants;
  }
}


class_alias(GoogleCloudDialogflowCxV3VariantsHistory::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3VariantsHistory');
