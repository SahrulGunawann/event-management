<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoCustomSuspensionRequest extends \Google\Model
{
  protected $postToQueueWithTriggerIdRequestType = GoogleInternalCloudCrmEventbusV3PostToQueueWithTriggerIdRequest::class;
  protected $postToQueueWithTriggerIdRequestDataType = '';
  
  public $suspensionInfoEventParameterKey;

  
  public function setPostToQueueWithTriggerIdRequest(GoogleInternalCloudCrmEventbusV3PostToQueueWithTriggerIdRequest $postToQueueWithTriggerIdRequest)
  {
    $this->postToQueueWithTriggerIdRequest = $postToQueueWithTriggerIdRequest;
  }
  
  public function getPostToQueueWithTriggerIdRequest()
  {
    return $this->postToQueueWithTriggerIdRequest;
  }
  
  public function setSuspensionInfoEventParameterKey($suspensionInfoEventParameterKey)
  {
    $this->suspensionInfoEventParameterKey = $suspensionInfoEventParameterKey;
  }
  
  public function getSuspensionInfoEventParameterKey()
  {
    return $this->suspensionInfoEventParameterKey;
  }
}


class_alias(EnterpriseCrmEventbusProtoCustomSuspensionRequest::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoCustomSuspensionRequest');
