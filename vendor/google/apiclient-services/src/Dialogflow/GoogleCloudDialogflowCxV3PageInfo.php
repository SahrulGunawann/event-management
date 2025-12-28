<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PageInfo extends \Google\Model
{
  
  public $currentPage;
  
  public $displayName;
  protected $formInfoType = GoogleCloudDialogflowCxV3PageInfoFormInfo::class;
  protected $formInfoDataType = '';

  
  public function setCurrentPage($currentPage)
  {
    $this->currentPage = $currentPage;
  }
  
  public function getCurrentPage()
  {
    return $this->currentPage;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFormInfo(GoogleCloudDialogflowCxV3PageInfoFormInfo $formInfo)
  {
    $this->formInfo = $formInfo;
  }
  
  public function getFormInfo()
  {
    return $this->formInfo;
  }
}


class_alias(GoogleCloudDialogflowCxV3PageInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PageInfo');
