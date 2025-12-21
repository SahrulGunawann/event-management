<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ExecutePluginInstanceActionRequest extends \Google\Model
{
  protected $actionExecutionDetailType = GoogleCloudApihubV1ActionExecutionDetail::class;
  protected $actionExecutionDetailDataType = '';

  
  public function setActionExecutionDetail(GoogleCloudApihubV1ActionExecutionDetail $actionExecutionDetail)
  {
    $this->actionExecutionDetail = $actionExecutionDetail;
  }
  
  public function getActionExecutionDetail()
  {
    return $this->actionExecutionDetail;
  }
}


class_alias(GoogleCloudApihubV1ExecutePluginInstanceActionRequest::class, 'Google_Service_APIhub_GoogleCloudApihubV1ExecutePluginInstanceActionRequest');
