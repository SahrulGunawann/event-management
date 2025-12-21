<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1PageInfo extends \Google\Model
{
  
  public $currentPage;
  
  public $displayName;
  protected $formInfoType = GoogleCloudDialogflowCxV3beta1PageInfoFormInfo::class;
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
  
  public function setFormInfo(GoogleCloudDialogflowCxV3beta1PageInfoFormInfo $formInfo)
  {
    $this->formInfo = $formInfo;
  }
  
  public function getFormInfo()
  {
    return $this->formInfo;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1PageInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1PageInfo');
