<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1PageInfoFormInfo extends \Google\Collection
{
  protected $collection_key = 'parameterInfo';
  protected $parameterInfoType = GoogleCloudDialogflowCxV3beta1PageInfoFormInfoParameterInfo::class;
  protected $parameterInfoDataType = 'array';

  
  public function setParameterInfo($parameterInfo)
  {
    $this->parameterInfo = $parameterInfo;
  }
  
  public function getParameterInfo()
  {
    return $this->parameterInfo;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1PageInfoFormInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1PageInfoFormInfo');
